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
