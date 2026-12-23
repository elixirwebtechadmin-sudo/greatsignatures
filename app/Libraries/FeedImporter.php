<?php

namespace App\Libraries;

use App\Models\FeedSourceModel;
use App\Models\NewsFeedModel;

/**
 * Pulls new items from every active RSS feed into the news_feed table.
 *
 * Visitors' browsers call /news/import after a page has loaded, so this runs
 * by itself whenever the site is used. However many visitors arrive, the feeds
 * are fetched at most once every INTERVAL seconds.
 */
class FeedImporter
{
    /** Minimum seconds between two fetches (120 = 2 minutes) */
    public const INTERVAL = 120;

    /** How many feeds are fetched each time (the rest follow on the next runs) */
    public const FEEDS_PER_RUN = 6;

    private static function stampFile(): string
    {
        return WRITEPATH . 'cache/feed_import.lock';
    }

    /** Makes the next visit fetch immediately (used after a feed is edited in admin) */
    public static function markDue(): void
    {
        if (is_file(self::stampFile())) {
            @file_put_contents(self::stampFile(), '0');
        }
    }

    /** @return array{status: string, inserted: int} */
    public function runIfDue(): array
    {
        $handle = @fopen(self::stampFile(), 'c+');
        if (!$handle) {
            log_message('error', 'Feed import skipped: writable/cache is not writable.');
            return ['status' => 'error', 'inserted' => 0];
        }

        // Only one request may import at a time
        if (!flock($handle, LOCK_EX | LOCK_NB)) {
            fclose($handle);
            return ['status' => 'running', 'inserted' => 0];
        }

        try {
            if (time() - (int) stream_get_contents($handle) < self::INTERVAL) {
                return ['status' => 'fresh', 'inserted' => 0];
            }

            // Stamp first, so a broken feed is not retried on every visit
            ftruncate($handle, 0);
            rewind($handle);
            fwrite($handle, (string) time());
            fflush($handle);

            ignore_user_abort(true);
            return ['status' => 'success', 'inserted' => $this->importAll()];
        } finally {
            flock($handle, LOCK_UN);
            fclose($handle);
        }
    }

    private function importAll(): int
    {
        $inserted = 0;
        // Only the feeds that waited longest, so each visit stays quick even with many feeds
        $model    = new FeedSourceModel();
        $tracked  = $model->db->fieldExists('last_fetched_at', 'feed_sources');
        $query    = $model->where('is_active', 1);
        $sources  = $tracked
            ? $query->orderBy('last_fetched_at IS NULL', 'DESC', false)->orderBy('last_fetched_at', 'ASC')->findAll(self::FEEDS_PER_RUN)
            : $query->orderBy('sort_order', 'ASC')->findAll();
        @set_time_limit(150);

        foreach ($sources as $source) {
            $inserted += $this->importSource($source, $tracked);
        }

        return $inserted;
    }

    /**
     * Fetches the feeds of one news category right away, when a visitor opens its
     * page (/news/africa) and they were not fetched in the last $maxAge seconds.
     */
    public function importCategory(string $category, int $maxAge = 600): int
    {
        $model   = new FeedSourceModel();
        $tracked = $model->db->fieldExists('last_fetched_at', 'feed_sources');
        $query   = $model->where('is_active', 1)->where('category', $category);
        if ($tracked) {
            $query->groupStart()->where('last_fetched_at', null)->orWhere('last_fetched_at <', date('Y-m-d H:i:s', time() - $maxAge))->groupEnd();
        }
        $sources = $query->findAll(5);
        if (!$sources || !$tracked) {
            return 0;
        }
        @set_time_limit(90);
        $inserted = 0;
        foreach ($sources as $source) {
            $inserted += $this->importSource($source, $tracked);
        }
        return $inserted;
    }

    private function importSource(array $source, bool $tracked): int
    {
        $inserted = 0;
        $this->lastItems = 0;
        if ($tracked) {
            (new FeedSourceModel())->db->table('feed_sources')->where('id', $source['id'])->update(['last_fetched_at' => date('Y-m-d H:i:s')]);
        }
        $body = $this->fetch($source['rss_url']);
        if ($body === null) {
            $this->saveStatus($source, $this->lastError);
            return 0;
        }

        $previous = libxml_use_internal_errors(true);
        $xml = simplexml_load_string($body, 'SimpleXMLElement', LIBXML_NONET | LIBXML_NOCDATA);
        libxml_clear_errors();
        libxml_use_internal_errors($previous);

        if (!$xml || (!isset($xml->channel->item) && !isset($xml->item))) {
            $this->lastError = 'This address did not return an RSS feed.';
            log_message('error', 'Not a valid RSS feed: ' . $source['rss_url']);
            $this->saveStatus($source, $this->lastError);
            return 0;
        }
        $items = isset($xml->channel->item) ? $xml->channel->item : $xml->item; // RSS 2.0 or RSS 1.0
        $this->lastItems = count($items);

        foreach ($items as $item) {
            try {
                $inserted += $this->saveItem($item, $source) ? 1 : 0;
            } catch (\Throwable $e) {
                // One bad item must not stop the rest
                log_message('error', 'Feed item not saved: ' . $e->getMessage());
            }
        }
        $this->saveStatus($source, '');

        return $inserted;
    }

    private int $lastItems = 0;

    /** Remembers whether the last fetch worked, for Admin > RSS Feeds */
    private function saveStatus(array $source, string $error): void
    {
        $db = (new FeedSourceModel())->db;
        if ($db->fieldExists('last_error', 'feed_sources')) {
            $db->table('feed_sources')->where('id', $source['id'])->update(['last_error' => mb_substr($error, 0, 255)]);
        }
    }

    private function saveItem(\SimpleXMLElement $item, array $source): bool
    {
        $model = new NewsFeedModel();
        $title = trim((string) $item->title);
        $link  = trim((string) $item->link);
        $guid  = trim((string) $item->guid) ?: $link;

        if ($title === '' || !preg_match('#^https?://#i', $link)) {
            return false;
        }
        if ($model->guidExists($guid) || $model->isDuplicate($link, $title)) {
            // Saved before with a small thumbnail: use the bigger photo now offered
            $image = $this->imageUrl($item);
            if ($image !== '') {
                $model->db->table('news_feed')->where('guid', $guid)->like('image_url', 'width=140')->update(['image_url' => $image]);
            }
            return false;
        }

        $published = strtotime((string) $item->pubDate) ?: time();

        return (bool) $model->insert([
            'title'       => mb_substr($this->plainText($title), 0, 500),
            'link'        => $link,
            'guid'        => $guid,
            'description' => trim(preg_replace('/\s*Continue reading\.*\s*$/u', '', $this->plainText(strip_tags((string) $item->description)))),
            'pub_date'    => date('Y-m-d H:i:s', min($published, time())),
            'category'    => $source['category'],
            'source'      => $source['source_name'] ?: 'News',
            'image_url'   => $this->imageUrl($item),
        ]);
    }

    /** Decodes &amp; etc. and drops emoji, which the news_feed table (utf8) cannot store */
    private function plainText(string $text): string
    {
        return NewsFeedModel::withoutEmoji(html_entity_decode($text, ENT_QUOTES | ENT_HTML5, 'UTF-8'));
    }

    /** Image from <media:content>, <media:thumbnail> or <enclosure> */
    private function imageUrl(\SimpleXMLElement $item): string
    {
        $candidates = [];
        $namespaces = $item->getNamespaces(true);
        if (isset($namespaces['media'])) {
            $media = $item->children($namespaces['media']);
            // Feeds often list the same photo in several sizes: take the widest
            $sized = [];
            foreach (['content', 'thumbnail'] as $tag) {
                foreach ($media->{$tag} as $m) {
                    $attr = $m->attributes();
                    if ((string) $attr['url'] !== '') {
                        $sized[(string) $attr['url']] = (int) $attr['width'];
                    }
                }
            }
            arsort($sized);
            $candidates = array_keys($sized);
        }
        if (isset($item->enclosure)) {
            $candidates[] = (string) $item->enclosure['url'];
        }

        foreach ($candidates as $url) {
            if (strlen($url) <= 500 && preg_match('#^https?://#i', $url)) {
                return $url;
            }
        }
        return '';
    }

    /** Last download error, shown in Admin > RSS Feeds */
    private string $lastError = '';

    private function fetch(string $url): ?string
    {
        $this->lastError = '';
        // The site says honestly who it is, with its address, like any RSS reader
        $agent = 'Mozilla/5.0 (compatible; WorldNewsTV-RSS/1.0; +' . rtrim((string) base_url(), '/') . ')';
        [$body, $code, $error] = $this->download($url, $agent);

        if ($body === false || $body === '' || $code >= 400) {
            $this->lastError = $error ?: ($code ? "The feed address answered with error {$code}" : 'Nothing was downloaded');
            if ($code === 403) {
                $this->lastError .= '. The news site does not allow downloads from this server; use a different feed for this tab.';
            }
            log_message('error', "RSS fetch failed ({$url}): " . $this->lastError);
            return null;
        }
        return ltrim($body, "\xEF\xBB\xBF \t\r\n"); // drop a BOM or spaces before <?xml
    }

    /** @return array{0: string|false, 1: int, 2: string} body, HTTP code, error */
    private function download(string $url, string $agent): array
    {
        // Windows/IIS PHP often has no certificate list, so HTTPS feeds fail;
        // use the bundled Mozilla list (app/ThirdParty/cacert/cacert.pem)
        $caFile  = APPPATH . 'ThirdParty/cacert/cacert.pem';
        $caFile  = is_file($caFile) ? $caFile : null;
        $headers = ['Accept: application/rss+xml, application/xml;q=0.9, text/xml;q=0.8, */*;q=0.5', 'Accept-Language: en'];

        if (function_exists('curl_init')) {
            $ch = curl_init($url);
            curl_setopt_array($ch, [
                CURLOPT_RETURNTRANSFER => true,
                CURLOPT_FOLLOWLOCATION => true,
                CURLOPT_MAXREDIRS      => 3,
                CURLOPT_PROTOCOLS      => CURLPROTO_HTTP | CURLPROTO_HTTPS,
                CURLOPT_CONNECTTIMEOUT => 8,
                CURLOPT_TIMEOUT        => 20,
                CURLOPT_ENCODING       => '',
                CURLOPT_USERAGENT      => $agent,
                CURLOPT_HTTPHEADER     => $headers,
            ] + ($caFile ? [CURLOPT_CAINFO => $caFile] : []));
            $body = curl_exec($ch);
            return [$body, (int) curl_getinfo($ch, CURLINFO_HTTP_CODE), curl_error($ch)];
        }

        // No curl extension on the server: plain PHP download
        $context = stream_context_create([
            'http' => ['timeout' => 20, 'follow_location' => 1, 'max_redirects' => 3, 'ignore_errors' => true,
                       'header' => ($agent !== '' ? "User-Agent: {$agent}\r\n" : '') . implode("\r\n", $headers) . "\r\n"],
            'ssl'  => $caFile ? ['cafile' => $caFile] : [],
        ]);
        $body = @file_get_contents($url, false, $context);
        $code = 0;
        foreach ($http_response_header ?? [] as $header) {
            if (preg_match('~^HTTP/\S+\s+(\d{3})~', $header, $m)) {
                $code = (int) $m[1];
            }
        }
        return [$body, $code, $body === false ? (error_get_last()['message'] ?? 'Download failed') : ''];
    }

    /**
     * Fetches one feed right now and says what happened (the "Fetch now" button).
     * @return array{ok: bool, added: int, items: int, message: string}
     */
    public function fetchOneNow(array $source): array
    {
        $added = $this->importSource($source, (new FeedSourceModel())->db->fieldExists('last_fetched_at', 'feed_sources'));
        return ['ok' => $this->lastError === '', 'added' => $added, 'items' => $this->lastItems, 'message' => $this->lastError];
    }
}
