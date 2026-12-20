<?php

namespace App\Models;

use CodeIgniter\Model;

class NavMenuModel extends Model
{
    protected $table         = 'nav_menu';
    protected $primaryKey    = 'id';
    protected $useTimestamps = true;
    protected $allowedFields = ['parent_id', 'feed_source_id', 'label', 'link', 'icon', 'badge_text', 'is_active', 'sort_order'];

    /** All top-level items with their active children nested, ready for the navbar view */
    public function getTree(): array
    {
        $feedModel = new FeedSourceModel();
        $feeds = array_column($feedModel->findAll(), null, 'id');

        $all = $this->where('is_active', 1)->orderBy('sort_order', 'ASC')->findAll();

        $resolveLabel = function ($row) use ($feeds) {
            if (!empty($row['feed_source_id']) && isset($feeds[$row['feed_source_id']])) {
                return $feeds[$row['feed_source_id']]['category']; // stays in sync with feed name automatically
            }
            return $row['label'];
        };

        $byParent = [];
        foreach ($all as $row) {
            $row['label'] = $resolveLabel($row);
            $byParent[$row['parent_id'] ?? 0][] = $row;
        }

        $build = function ($parentId) use (&$build, $byParent) {
            $items = $byParent[$parentId] ?? [];
            foreach ($items as &$item) {
                $item['children'] = $build($item['id']);
            }
            return $items;
        };

        return $build(0);
    }

    /** Top-level items only, for populating the "Parent" dropdown in the admin form */
    public function getTopLevelOptions(): array
    {
        return $this->where('parent_id', null)->orderBy('sort_order', 'ASC')->findAll();
    }
}
