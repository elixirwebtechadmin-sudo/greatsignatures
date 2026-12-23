<?php

namespace App\Controllers\Admin;

use App\Models\NavMenuModel;
use App\Models\FeedSourceModel;

class NavMenuController extends AdminBaseController
{
    protected string $activeMenu = 'nav_menu';

    public function index()
    {
        $model = new NavMenuModel();
        $items = $model->orderBy('parent_id', 'ASC')->orderBy('sort_order', 'ASC')->findAll();
        $feeds = (new FeedSourceModel())->findAll();
        $feedsById = array_column($feeds, null, 'id');

        // resolve labels for feed-linked items so the list shows the synced name
        foreach ($items as &$item) {
            if (!empty($item['feed_source_id']) && isset($feedsById[$item['feed_source_id']])) {
                $item['label'] = $feedsById[$item['feed_source_id']]['category'] . ' (synced from feed)';
            }
        }

        return $this->adminView('admin/nav_menu/index', ['items' => $items]);
    }

    public function create()
    {
        return $this->adminView('admin/nav_menu/form', [
            'item'    => null,
            'parents' => (new NavMenuModel())->getTopLevelOptions(),
            'feeds'   => (new FeedSourceModel())->findAll(),
        ]);
    }

    public function edit(int $id)
    {
        $item = (new NavMenuModel())->find($id);
        if (!$item) {
            return redirect()->to('/admin/nav-menu')->with('error', 'Menu item not found.');
        }
        return $this->adminView('admin/nav_menu/form', [
            'item'    => $item,
            'parents' => (new NavMenuModel())->where('id !=', $id)->getTopLevelOptions(),
            'feeds'   => (new FeedSourceModel())->findAll(),
        ]);
    }

    public function store()
    {
        return $this->save(null);
    }

    public function update(int $id)
    {
        return $this->save($id);
    }

    private function save(?int $id)
    {
        $feedSourceId = $this->request->getPost('feed_source_id') ?: null;
        $label = $this->request->getPost('label');

        if (!$feedSourceId && trim((string) $label) === '') {
            return redirect()->back()->withInput()->with('error', 'Enter a label, or link this item to a feed.');
        }

        $data = [
            'parent_id'      => $this->request->getPost('parent_id') ?: null,
            'feed_source_id' => $feedSourceId,
            'label'          => $label,
            'link'           => $this->request->getPost('link') ?: '#',
            'icon'           => $this->request->getPost('icon'),
            'badge_text'     => $this->request->getPost('badge_text'),
            'is_active'      => $this->request->getPost('is_active') ? 1 : 0,
            'sort_order'     => (int) $this->request->getPost('sort_order'),
        ];

        $model = new NavMenuModel();
        if ($id) {
            $model->update($id, $data);
        } else {
            $model->insert($data);
        }

        return redirect()->to('/admin/nav-menu')->with('success', 'Menu item saved.');
    }

    /** The "News" menu is built from the RSS feeds, so it has its own switch */
    public function newsMenu()
    {
        $db = db_connect();
        if (!$db->fieldExists('show_news_menu', 'site_settings')) {
            return redirect()->to('/admin/nav-menu')->with('error', 'The database needs an update first: see the Dashboard.');
        }
        $db->table('site_settings')->where('id', 1)->update(['show_news_menu' => $this->request->getPost('show') ? 1 : 0]);
        return redirect()->to('/admin/nav-menu')->with('success', 'News menu ' . ($this->request->getPost('show') ? 'switched on.' : 'switched off.'));
    }

    public function delete(int $id)
    {
        // children of this item become top-level rather than orphaned/deleted
        $model = new NavMenuModel();
        $model->where('parent_id', $id)->set('parent_id', null)->update();
        $model->delete($id);
        return redirect()->to('/admin/nav-menu')->with('success', 'Menu item deleted.');
    }
}
