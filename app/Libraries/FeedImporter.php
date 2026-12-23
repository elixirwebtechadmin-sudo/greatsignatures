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
        if ($tracked) {
            (new FeedSourceModel())->db->table('feed_sources')->where('id', $source['id'])->update(['last_fetched_at' => date('Y-m-d H:i:s')]);
        }
        $body = $this->fetch($source['rss_url']);
        if ($body === null) {
            return 0;
        }

        $previous = libxml_use_internal_errors(true);
        $xml = simplexml_load_string($body, 'SimpleXMLElement', LIBXML_NONET | LIBXML_NOCDATA);
        libxml_clear_errors();
        libxml_use_internal_errors($previous);

        if (!$xml || !isset($xml->channel->item)) {
            log_message('error', 'Not a valid RSS feed: ' . $source['rss_url']);
            return 0;
        }

        foreach ($xml->channel->item as $item) {
            try {
                $inserted += $this->saveItem($item, $source) ? 1 : 0;
            } catch (\Throwable $e) {
                // One bad item must not stop the rest
                log_message('error', 'Feed item not saved: ' . $e->getMessage());
            }
        }

        return $inserted;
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

    private function fetch(string $url): ?string
    {
        $ch = curl_init($url);
        curl_setopt_array($ch, [
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_FOLLOWLOCATION => true,
            CURLOPT_MAXREDIRS      => 3,
            CURLOPT_PROTOCOLS      => CURLPROTO_HTTP | CURLPROTO_HTTPS,
            CURLOPT_CONNECTTIMEOUT => 5,
            CURLOPT_TIMEOUT        => 15,
            CURLOPT_USERAGENT      => 'Mozilla/5.0 (Compatible RSS Reader)',
        ]);
        $body  = curl_exec($ch);
        $code  = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        $error = curl_error($ch);

        if ($body === false || $code >= 400) {
            log_message('error', "RSS fetch failed ({$url}): " . ($error ?: "HTTP {$code}"));
            return null;
        }
        return $body;
    }
}
