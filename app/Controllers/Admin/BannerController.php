<?php

namespace App\Controllers\Admin;

use App\Models\BannerModel;
use App\Libraries\AdminUpload;

class BannerController extends AdminBaseController
{
    protected string $activeMenu = 'banners';

    public function index()
    {
        $model = new BannerModel();
        $banners = $model->orderBy('slot', 'ASC')->orderBy('sort_order', 'ASC')->findAll();
        return $this->adminView('admin/banners/index', ['banners' => $banners, 'slots' => BannerModel::SLOTS]);
    }

    public function create()
    {
        return $this->adminView('admin/banners/form', ['banner' => null, 'slots' => BannerModel::SLOTS]);
    }

    public function edit(int $id)
    {
        $banner = (new BannerModel())->find($id);
        if (!$banner) {
            return redirect()->to('/admin/banners')->with('error', 'Banner not found.');
        }
        return $this->adminView('admin/banners/form', ['banner' => $banner, 'slots' => BannerModel::SLOTS]);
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
        $model = new BannerModel();
        $existing = $id ? $model->find($id) : null;

        $slot = $this->request->getPost('slot');
        if (!$slot || !array_key_exists($slot, BannerModel::SLOTS)) {
            return redirect()->back()->withInput()->with('error', 'Please choose a valid banner slot.');
        }

        $image = AdminUpload::handle($this->request->getFile('image'), 'banners', AdminUpload::chosen($this->request->getPost('image_existing'), 'banners') ?? ($existing['image'] ?? null));
        if (!$image) {
            return redirect()->back()->withInput()->with('error', 'A banner image is required.');
        }

        $data = [
            'slot'       => $slot,
            'image'      => $image,
            'link_url'   => $this->request->getPost('link_url') ?: '#',
            'alt_text'   => $this->request->getPost('alt_text'),
            'is_active'  => $this->request->getPost('is_active') ? 1 : 0,
            'sort_order' => (int) $this->request->getPost('sort_order'),
        ];

        if ($id) {
            $model->update($id, $data);
        } else {
            $model->insert($data);
        }

        return redirect()->to('/admin/banners')->with('success', 'Banner saved.');
    }

    public function delete(int $id)
    {
        (new BannerModel())->delete($id);
        return redirect()->to('/admin/banners')->with('success', 'Banner deleted.');
    }
}
