<?php
namespace App\Controllers;

use App\Models\NewsFeedModel;

class NewsImport extends BaseController
{
    // Different Hindu RSS categories aap yahan add kar sakte ho
    protected $feeds = [
        'National' => 'https://www.thehindu.com/news/national/feeder/default.rss',
        'World'    => 'https://www.thehindu.com/news/international/feeder/default.rss',
        'Business' => 'https://www.thehindu.com/business/feeder/default.rss',
        'Sports'   => 'https://www.thehindu.com/sport/feeder/default.rss',
    ];

    public function importFeeds()
    {
        $model = new NewsFeedModel();
        $totalInserted = 0;

        foreach ($this->feeds as $category => $url) {
            $xmlContent = $this->fetchFeed($url);
            if (!$xmlContent) continue;

            libxml_use_internal_errors(true);
            $xml = simplexml_load_string($xmlContent);

            if (!$xml || !isset($xml->channel->item)) continue;

            foreach ($xml->channel->item as $item) {
                $guid = (string) ($item->guid ?? $item->link);

                if ($model->guidExists($guid)) {
                    continue; // pehle se hai, skip karo
                }

                // <media:content> ya <enclosure> se image nikalna
                $namespaces = $item->getNameSpaces(true);
                $imageUrl = null;

                if (isset($namespaces['media'])) {
                    $media = $item->children($namespaces['media']);
                    if (isset($media->content)) {
                        $attrs = $media->content->attributes();
                        $imageUrl = (string) ($attrs['url'] ?? '');
                    }
                }
                if (!$imageUrl && isset($item->enclosure)) {
                    $attrs = $item->enclosure->attributes();
                    $imageUrl = (string) ($attrs['url'] ?? '');
                }

                $data = [
                    'title'       => (string) $item->title,
                    'link'        => (string) $item->link,
                    'guid'        => $guid,
                    'description' => strip_tags((string) $item->description),
                    'pub_date'    => date('Y-m-d H:i:s', strtotime((string) $item->pubDate)),
                    'category'    => $category,
                    'source'      => 'The Hindu',
                    'image_url'   => $imageUrl,
                ];

                $model->insert($data);
                $totalInserted++;
            }
        }

        return $this->response->setJSON([
            'status'   => 'success',
            'inserted' => $totalInserted
        ]);
    }

    private function fetchFeed(string $url): ?string
    {
        // cURL zyada reliable hai file_get_contents se
        $ch = curl_init($url);
        curl_setopt_array($ch, [
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_TIMEOUT        => 15,
            CURLOPT_USERAGENT      => 'Mozilla/5.0 (Compatible RSS Reader)',
            CURLOPT_SSL_VERIFYPEER => true,
        ]);
        $result = curl_exec($ch);
        $error  = curl_error($ch);
        curl_close($ch);

        if ($error) {
            log_message('error', 'RSS fetch failed: ' . $error);
            return null;
        }
        return $result;
    }
}