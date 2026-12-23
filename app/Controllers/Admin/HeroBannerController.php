<?php

namespace App\Controllers\Admin;

use App\Models\HeroBannerModel;
use App\Libraries\AdminUpload;

/**
 * Manages the homepage hero carousel. Supports multiple slides —
 * each with its own background image, headline, stats, CTA, and badge.
 */
class HeroBannerController extends AdminBaseController
{
    protected string $activeMenu = 'hero_banners';

    public function index()
    {
        $banners = (new HeroBannerModel())->orderBy('sort_order', 'ASC')->findAll();
        return $this->adminView('admin/hero_banners/index', ['banners' => $banners]);
    }

    public function create()
    {
        return $this->adminView('admin/hero_banners/form', ['banner' => null]);
    }

    public function edit(int $id)
    {
        $banner = (new HeroBannerModel())->find($id);
        if (!$banner) {
            return redirect()->to('/admin/hero-banners')->with('error', 'Main banner not found.');
        }
        return $this->adminView('admin/hero_banners/form', ['banner' => $banner]);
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
        $model    = new HeroBannerModel();
        $existing = $id ? $model->find($id) : null;

        // background_image = full-bleed photo behind the hero text
        $backgroundImage = AdminUpload::handle(
            $this->request->getFile('background_image'),
            'hero',
            AdminUpload::chosen($this->request->getPost('background_image_existing'), 'hero') ?? ($existing['background_image'] ?? null)
        );

        // image = the small illustration/icon graphic on the right side
        $image = AdminUpload::handle(
            $this->request->getFile('image'),
            'hero',
            AdminUpload::chosen($this->request->getPost('image_existing'), 'hero') ?? ($existing['image'] ?? null)
        );

        $data = [
            'tag'              => $this->request->getPost('tag'),
            'headline'         => $this->request->getPost('headline'),
            'stat1'            => $this->request->getPost('stat1'),
            'stat2'            => $this->request->getPost('stat2'),
            'cta_text'         => $this->request->getPost('cta_text'),
            'cta_link'         => $this->request->getPost('cta_link'),
            'hashtag'          => $this->request->getPost('hashtag'),
            'footnote'         => $this->request->getPost('footnote'),
            'image'            => $image,
            'background_image' => $backgroundImage,
            'badge_eyebrow'    => $this->request->getPost('badge_eyebrow'),
            'badge_name'       => $this->request->getPost('badge_name'),
            'badge_name2'      => $this->request->getPost('badge_name2'),
            'is_active'        => $this->request->getPost('is_active') ? 1 : 0,
            'sort_order'       => (int) $this->request->getPost('sort_order'),
        ];

        if ($id) {
            $model->update($id, $data);
        } else {
            $model->insert($data);
        }

        return redirect()->to('/admin/hero-banners')->with('success', 'Main banner saved.');
    }

    public function delete(int $id)
    {
        (new HeroBannerModel())->delete($id);
        return redirect()->to('/admin/hero-banners')->with('success', 'Main banner deleted.');
    }

    /** AJAX: toggle active/inactive without a full page reload */
    public function toggleStatus(int $id)
    {
        $model  = new HeroBannerModel();
        $banner = $model->find($id);

        if (!$banner) {
            return $this->response->setJSON(['success' => false, 'message' => 'Not found']);
        }

        $newStatus = $banner['is_active'] ? 0 : 1;
        $model->update($id, ['is_active' => $newStatus]);

        return $this->response->setJSON(['success' => true, 'status' => $newStatus]);
    }
}
