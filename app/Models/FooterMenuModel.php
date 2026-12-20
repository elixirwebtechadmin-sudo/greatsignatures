<?php

namespace App\Models;

use CodeIgniter\Model;

class FooterMenuModel extends Model
{
    protected $table         = 'footer_menu';
    protected $primaryKey    = 'id';
    protected $useTimestamps = true;
    protected $allowedFields = ['group_id', 'label', 'link', 'icon', 'sort_order', 'is_active'];

    /** All footer groups with their active items nested, ready for the footer view */
    public function getTree(): array
    {
        $groupModel = new FooterGroupModel();
        $groups = $groupModel->orderBy('sort_order', 'ASC')->findAll();

        $items = $this->where('is_active', 1)->orderBy('sort_order', 'ASC')->findAll();

        $byGroup = [];
        foreach ($items as $item) {
            $byGroup[$item['group_id']][] = $item;
        }

        foreach ($groups as &$group) {
            $group['items'] = $byGroup[$group['id']] ?? [];
        }

        return $groups;
    }
}
