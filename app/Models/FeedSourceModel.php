<?php

namespace App\Models;

use CodeIgniter\Model;

class FeedSourceModel extends Model
{
    protected $table         = 'feed_sources';
    protected $primaryKey    = 'id';
    protected $useTimestamps = true;
    protected $allowedFields = ['category', 'rss_url', 'source_name', 'is_active', 'sort_order'];
    protected $validationRules = [
        'category' => 'required|max_length[100]',
        'rss_url'  => 'required|valid_url|max_length[500]',
    ];

    /** Public page of a feed category, e.g. "World News" => /news/world-news */
    public static function categoryUrl(array $feed): string
    {
        return '/news/' . self::categorySlug($feed);
    }

    private static function categorySlug(array $feed): string
    {
        $slug = url_title($feed['category'], '-', true);
        // Names in Hindi etc. cannot be used in the URL, so fall back to the feed id
        return preg_match('/^[a-z0-9_-]+$/', $slug) && $slug !== 'import' ? $slug : 'feed-' . $feed['id'];
    }

    public function findCategoryBySlug(string $slug): ?string
    {
        foreach ($this->where('is_active', 1)->findAll() as $feed) {
            if (self::categorySlug($feed) === strtolower($slug)) {
                return $feed['category'];
            }
        }
        return null;
    }

    /** [ 'National' => 'https://...', ... ] shape used by NewsImport */
    public function getActiveFeedsMap(): array
    {
        $rows = $this->where('is_active', 1)->orderBy('sort_order', 'ASC')->findAll();
        $map = [];
        foreach ($rows as $row) {
            $map[$row['category']] = $row['rss_url'];
        }
        return $map;
    }
}
