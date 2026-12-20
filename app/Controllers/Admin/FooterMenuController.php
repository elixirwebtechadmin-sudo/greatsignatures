<?php

namespace App\Controllers\Admin;

use App\Models\FooterMenuModel;
use App\Models\FooterGroupModel;

class FooterMenuController extends AdminBaseController
{
    protected string $activeMenu = 'footer_menu';

    public function index()
    {
        $groupModel = new FooterGroupModel();
        $itemModel  = new FooterMenuModel();

        $groups = $groupModel->orderBy('sort_order', 'ASC')->findAll();
        $items  = $itemModel->orderBy('group_id', 'ASC')->orderBy('sort_order', 'ASC')->findAll();

        $groupsById = array_column($groups, null, 'id');

        return $this->adminView('admin/footer_menu/index', [
            'groups'     => $groups,
            'items'      => $items,
            'groupsById' => $groupsById,
        ]);
    }

    // ---------------- Groups (footer columns) ----------------

    public function createGroup()
    {
        return $this->adminView('admin/footer_menu/group_form', ['group' => null]);
    }

    public function editGroup(int $id)
    {
        $group = (new FooterGroupModel())->find($id);
        if (!$group) {
            return redirect()->to('/admin/footer-menu')->with('error', 'Group not found.');
        }
        return $this->adminView('admin/footer_menu/group_form', ['group' => $group]);
    }

    public function storeGroup()
    {
        return $this->saveGroup(null);
    }

    public function updateGroup(int $id)
    {
        return $this->saveGroup($id);
    }

    private function saveGroup(?int $id)
    {
        $data = [
            'title'      => $this->request->getPost('title'),
            'sort_order' => (int) $this->request->getPost('sort_order'),
        ];

        $model = new FooterGroupModel();
        if ($id) {
            $model->update($id, $data);
        } else {
            $model->insert($data);
        }

        return redirect()->to('/admin/footer-menu')->with('success', 'Footer group saved.');
    }

    public function deleteGroup(int $id)
    {
        (new FooterMenuModel())->where('group_id', $id)->delete();
        (new FooterGroupModel())->delete($id);
        return redirect()->to('/admin/footer-menu')->with('success', 'Footer group and its links deleted.');
    }

    // ---------------- Items (individual footer links) ----------------

    public function createItem()
    {
        return $this->adminView('admin/footer_menu/item_form', [
            'item'   => null,
            'groups' => (new FooterGroupModel())->orderBy('sort_order', 'ASC')->findAll(),
        ]);
    }

    public function editItem(int $id)
    {
        $item = (new FooterMenuModel())->find($id);
        if (!$item) {
            return redirect()->to('/admin/footer-menu')->with('error', 'Footer link not found.');
        }
        return $this->adminView('admin/footer_menu/item_form', [
            'item'   => $item,
            'groups' => (new FooterGroupModel())->orderBy('sort_order', 'ASC')->findAll(),
        ]);
    }

    public function storeItem()
    {
        return $this->saveItem(null);
    }

    public function updateItem(int $id)
    {
        return $this->saveItem($id);
    }

    private function saveItem(?int $id)
    {
        $data = [
            'group_id'   => $this->request->getPost('group_id'),
            'label'      => $this->request->getPost('label'),
            'link'       => $this->request->getPost('link') ?: '#',
            'icon'       => $this->request->getPost('icon'),
            'sort_order' => (int) $this->request->getPost('sort_order'),
            'is_active'  => $this->request->getPost('is_active') ? 1 : 0,
        ];

        $model = new FooterMenuModel();
        if ($id) {
            $model->update($id, $data);
        } else {
            $model->insert($data);
        }

        return redirect()->to('/admin/footer-menu')->with('success', 'Footer link saved.');
    }

    public function deleteItem(int $id)
    {
        (new FooterMenuModel())->delete($id);
        return redirect()->to('/admin/footer-menu')->with('success', 'Footer link deleted.');
    }
}
