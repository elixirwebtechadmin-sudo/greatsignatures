<?php

namespace App\Controllers\Admin;

use App\Models\EntrepreneurModel;
use App\Models\EntrepreneurAchievementModel;
use App\Models\EntrepreneurAwardModel;
use App\Models\EntrepreneurGalleryModel;
use App\Models\EntrepreneurFamilyModel;
use App\Models\EntrepreneurMomentModel;
use App\Libraries\AdminUpload;

class EntrepreneurController extends AdminBaseController
{
    protected string $activeMenu = 'entrepreneurs';

    public function index()
    {
        $model = new EntrepreneurModel();
        $entrepreneurs = $model->orderBy('sort_order', 'ASC')->orderBy('id', 'DESC')->findAll();
        return $this->adminView('admin/entrepreneurs/index', ['entrepreneurs' => $entrepreneurs]);
    }

    public function create()
    {
        return $this->adminView('admin/entrepreneurs/form', [
            'entrepreneur' => null,
            'achievements' => [],
            'awards'       => [],
            'gallery'      => [],
            'family'       => [],
            'moments'      => [],
        ]);
    }

    public function edit(int $id)
    {
        $model = new EntrepreneurModel();
        $entrepreneur = $model->find($id);
        if (!$entrepreneur) {
            return redirect()->to('/admin/entrepreneurs')->with('error', 'Business profile not found.');
        }

        return $this->adminView('admin/entrepreneurs/form', [
            'entrepreneur' => $entrepreneur,
            'achievements' => (new EntrepreneurAchievementModel())->where('entrepreneur_id', $id)->orderBy('sort_order', 'ASC')->findAll(),
            'awards'       => (new EntrepreneurAwardModel())->where('entrepreneur_id', $id)->orderBy('sort_order', 'ASC')->findAll(),
            'gallery'      => (new EntrepreneurGalleryModel())->where('entrepreneur_id', $id)->orderBy('sort_order', 'ASC')->findAll(),
            'family'       => (new EntrepreneurFamilyModel())->where('entrepreneur_id', $id)->orderBy('sort_order', 'ASC')->findAll(),
            'moments'      => (new EntrepreneurMomentModel())->where('entrepreneur_id', $id)->orderBy('sort_order', 'ASC')->findAll(),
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

    /** Shared create/update handler */
    private function save(?int $id)
    {
        $model = new EntrepreneurModel();
        $existing = $id ? $model->find($id) : null;

        $name = trim((string) $this->request->getPost('name'));
        if ($name === '') {
            return redirect()->back()->withInput()->with('error', 'Name is required.');
        }

        $slugInput = trim((string) $this->request->getPost('slug'));
        $slug = $model->makeUniqueSlug($slugInput !== '' ? $slugInput : $name, $id);

        $photo = AdminUpload::handle($this->request->getFile('photo'), 'entrepreneurs', $existing['photo'] ?? null);

        $data = [
            'slug'             => $slug,
            'name'             => $name,
            'designation'      => $this->request->getPost('designation'),
            'company_name'     => $this->request->getPost('company_name'),
            'photo'            => $photo,
            'address'          => $this->request->getPost('address'),
            'phone'            => $this->request->getPost('phone'),
            'email'            => $this->request->getPost('email'),
            'motto'            => $this->request->getPost('motto'),
            'education'        => $this->request->getPost('education'),
            'description'      => $this->request->getPost('description'),
            'company_industry' => $this->request->getPost('company_industry'),
            'company_founded'  => $this->request->getPost('company_founded'),
            'company_hq'       => $this->request->getPost('company_hq'),
            'company_website'  => $this->request->getPost('company_website'),
            'is_active'        => $this->request->getPost('is_active') ? 1 : 0,
            'sort_order'       => (int) $this->request->getPost('sort_order'),
        ];

        if ($id) {
            $model->update($id, $data);
        } else {
            $id = $model->insert($data, true);
        }

        $this->syncAchievements($id);
        $this->syncAwards($id);
        $this->syncGallery($id);
        $this->syncFamily($id);
        $this->syncMoments($id);

        return redirect()->to('/admin/entrepreneurs')->with('success', 'Profile saved successfully.');
    }

    public function delete(int $id)
    {
        (new EntrepreneurModel())->delete($id); // FK cascades remove child rows
        return redirect()->to('/admin/entrepreneurs')->with('success', 'Profile deleted.');
    }

    // ---- Repeatable-section sync helpers (delete-all-then-reinsert per entrepreneur) ----

    private function syncAchievements(int $entId): void
    {
        $model = new EntrepreneurAchievementModel();
        $model->where('entrepreneur_id', $entId)->delete();

        $titles = $this->request->getPost('achievement_title') ?? [];
        $badges = $this->request->getPost('achievement_badge') ?? [];
        $descs  = $this->request->getPost('achievement_description') ?? [];

        foreach ($titles as $i => $title) {
            if (trim((string) $title) === '') continue;
            $model->insert([
                'entrepreneur_id' => $entId,
                'badge_label'     => $badges[$i] ?? '',
                'title'           => $title,
                'description'     => $descs[$i] ?? '',
                'sort_order'      => $i,
            ]);
        }
    }

    private function syncAwards(int $entId): void
    {
        $model = new EntrepreneurAwardModel();
        $model->where('entrepreneur_id', $entId)->delete();

        $names = $this->request->getPost('award_name') ?? [];
        $icons = $this->request->getPost('award_icon') ?? [];
        $orgs  = $this->request->getPost('award_organization') ?? [];

        foreach ($names as $i => $name) {
            if (trim((string) $name) === '') continue;
            $model->insert([
                'entrepreneur_id' => $entId,
                'icon'            => $icons[$i] ?? '🏆',
                'name'            => $name,
                'organization'    => $orgs[$i] ?? '',
                'sort_order'      => $i,
            ]);
        }
    }

    private function syncGallery(int $entId): void
    {
        $model = new EntrepreneurGalleryModel();
        $existingRows = $model->where('entrepreneur_id', $entId)->findAll();
        $existingPaths = array_column($existingRows, 'image');
        $model->where('entrepreneur_id', $entId)->delete();

        $existingKeep = $this->request->getPost('gallery_existing') ?? []; // paths the user chose to keep
        foreach ($existingKeep as $i => $path) {
            if (in_array($path, $existingPaths, true)) {
                $model->insert(['entrepreneur_id' => $entId, 'image' => $path, 'sort_order' => $i]);
            }
        }

        $files = $this->request->getFileMultiple('gallery_new') ?? [];
        $next = count($existingKeep);
        foreach ($files as $file) {
            $path = AdminUpload::handle($file, 'gallery');
            if ($path) {
                $model->insert(['entrepreneur_id' => $entId, 'image' => $path, 'sort_order' => $next++]);
            }
        }
    }

    private function syncFamily(int $entId): void
    {
        $model = new EntrepreneurFamilyModel();
        $model->where('entrepreneur_id', $entId)->delete();

        $names     = $this->request->getPost('family_name') ?? [];
        $relations = $this->request->getPost('family_relation') ?? [];
        $existingPhotos = $this->request->getPost('family_existing_photo') ?? [];
        $files     = $this->request->getFileMultiple('family_photo') ?? [];

        foreach ($names as $i => $name) {
            if (trim((string) $name) === '') continue;
            $photo = $existingPhotos[$i] ?? null;
            if (isset($files[$i])) {
                $photo = AdminUpload::handle($files[$i], 'family', $photo);
            }
            $model->insert([
                'entrepreneur_id' => $entId,
                'photo'           => $photo,
                'name'            => $name,
                'relation'        => $relations[$i] ?? '',
                'sort_order'      => $i,
            ]);
        }
    }

    private function syncMoments(int $entId): void
    {
        $model = new EntrepreneurMomentModel();
        $model->where('entrepreneur_id', $entId)->delete();

        $captions = $this->request->getPost('moment_caption') ?? [];
        $existingImages = $this->request->getPost('moment_existing_image') ?? [];
        $files = $this->request->getFileMultiple('moment_image') ?? [];

        foreach ($captions as $i => $caption) {
            $image = $existingImages[$i] ?? null;
            if (isset($files[$i])) {
                $image = AdminUpload::handle($files[$i], 'moments', $image);
            }
            if (!$image) continue; // moment needs an image
            $model->insert([
                'entrepreneur_id' => $entId,
                'image'           => $image,
                'caption'         => $caption,
                'sort_order'      => $i,
            ]);
        }
    }
}
