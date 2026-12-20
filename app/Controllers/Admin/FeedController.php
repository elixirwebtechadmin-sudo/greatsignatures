<?php

namespace App\Controllers\Admin;

use App\Libraries\FeedImporter;
use App\Models\FeedSourceModel;

class FeedController extends AdminBaseController
{
    protected string $activeMenu = 'feeds';

    public function index()
    {
        $feeds = (new FeedSourceModel())->orderBy('sort_order', 'ASC')->findAll();
        return $this->adminView('admin/feeds/index', ['feeds' => $feeds]);
    }

    public function create()
    {
        return $this->adminView('admin/feeds/form', ['feed' => null]);
    }

    public function edit(int $id)
    {
        $feed = (new FeedSourceModel())->find($id);
        if (!$feed) {
            return redirect()->to('/admin/feeds')->with('error', 'Feed not found.');
        }
        return $this->adminView('admin/feeds/form', ['feed' => $feed]);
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
        $model = new FeedSourceModel();

        $data = [
            'category'    => $this->request->getPost('category'),
            'rss_url'     => $this->request->getPost('rss_url'),
            'source_name' => $this->request->getPost('source_name') ?: 'The Hindu',
            'is_active'   => $this->request->getPost('is_active') ? 1 : 0,
            'sort_order'  => (int) $this->request->getPost('sort_order'),
        ];

        if (!$model->validate($data)) {
            return redirect()->back()->withInput()->with('errors', $model->errors());
        }

        if ($id) {
            $model->update($id, $data);
        } else {
            $model->insert($data);
        }

        FeedImporter::markDue(); // fetch it on the next visit instead of waiting

        // Note: this feed's category name is automatically reflected anywhere
        // in the nav menu that links to it (see NavMenuModel::getTree()).
        return redirect()->to('/admin/feeds')->with('success', 'Feed source saved. Nav menu items linked to it are updated automatically.');
    }

    public function delete(int $id)
    {
        (new FeedSourceModel())->delete($id);
        return redirect()->to('/admin/feeds')->with('success', 'Feed source deleted.');
    }
}
