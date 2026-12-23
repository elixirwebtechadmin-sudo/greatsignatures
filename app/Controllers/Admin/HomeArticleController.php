<?php

namespace App\Controllers\Admin;

use App\Models\HomeArticleModel;
use App\Libraries\AdminUpload;

class HomeArticleController extends AdminBaseController
{
    protected string $activeMenu = 'home_articles';

    public function index()
    {
        $model = new HomeArticleModel();
        $articles = $model->orderBy('section', 'ASC')->orderBy('sort_order', 'ASC')->findAll();
        return $this->adminView('admin/home_articles/index', ['articles' => $articles]);
    }

    public function create()
    {
        return $this->adminView('admin/home_articles/form', ['article' => null]);
    }

    public function edit(int $id)
    {
        $article = (new HomeArticleModel())->find($id);
        if (!$article) {
            return redirect()->to('/admin/home-articles')->with('error', 'Article not found.');
        }
        return $this->adminView('admin/home_articles/form', ['article' => $article]);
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
        $model = new HomeArticleModel();
        $existing = $id ? $model->find($id) : null;

        $title = trim((string) $this->request->getPost('title'));
        if ($title === '') {
            return redirect()->back()->withInput()->with('error', 'Title is required.');
        }

        $image = AdminUpload::handle($this->request->getFile('image'), 'articles', AdminUpload::chosen($this->request->getPost('image_existing'), 'articles') ?? ($existing['image'] ?? null));

        $data = [
            'section'     => $this->request->getPost('section') ?: 'grid1',
            'title'       => $title,
            'image'       => $image,
            'description' => $this->request->getPost('description'),
            'link_url'    => $this->request->getPost('link_url') ?: '#',
            'link_text'   => $this->request->getPost('link_text') ?: 'READ MORE',
            'is_active'   => $this->request->getPost('is_active') ? 1 : 0,
            'sort_order'  => (int) $this->request->getPost('sort_order'),
        ];

        if ($id) {
            $model->update($id, $data);
        } else {
            $model->insert($data);
        }

        return redirect()->to('/admin/home-articles')->with('success', 'Article saved.');
    }

    public function delete(int $id)
    {
        (new HomeArticleModel())->delete($id);
        return redirect()->to('/admin/home-articles')->with('success', 'Article deleted.');
    }
}
