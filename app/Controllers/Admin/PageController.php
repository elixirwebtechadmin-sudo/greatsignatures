<?php

namespace App\Controllers\Admin;

use App\Models\EntrepreneurModel;
use App\Models\PageModel;

class PageController extends AdminBaseController
{
    protected string $activeMenu = 'pages';

    public function index()
    {
        $model = new PageModel();
        $ready = $model->ready();
        if ($ready) {
            $model->addDefaults();
        }

        return $this->adminView('admin/pages/index', [
            'ready' => $ready,
            'pages' => $ready ? $model->orderBy('title', 'ASC')->findAll() : [],
        ]);
    }

    public function create()
    {
        return $this->form(null);
    }

    public function edit(int $id)
    {
        $page = $this->find($id);
        return $page ? $this->form($page) : $this->notFound();
    }

    public function store()
    {
        return $this->save(null);
    }

    public function update(int $id)
    {
        $page = $this->find($id);
        return $page ? $this->save($page) : $this->notFound();
    }

    public function delete(int $id)
    {
        if (!$this->find($id)) {
            return $this->notFound();
        }
        (new PageModel())->delete($id);
        return redirect()->to('/admin/pages')->with('success', 'Page deleted.');
    }

    public function restore()
    {
        $model = new PageModel();
        if ($model->ready()) {
            $added = $model->installDefaults();
            return redirect()->to('/admin/pages')->with('success', $added ? "{$added} starting page(s) added." : 'All starting pages are already here.');
        }
        return redirect()->to('/admin/pages');
    }

    private function form(?array $page)
    {
        if (!(new PageModel())->ready()) {
            return redirect()->to('/admin/pages');
        }
        return $this->adminView('admin/pages/form', ['page' => $page]);
    }

    private function save(?array $existing)
    {
        $model = new PageModel();
        if (!$model->ready()) {
            return redirect()->to('/admin/pages');
        }

        $id      = $existing ? (int) $existing['id'] : null;
        $title   = trim((string) $this->request->getPost('title'));
        $content = trim((string) $this->request->getPost('content'));
        $slug    = trim((string) $this->request->getPost('slug'));
        $slug    = url_title($slug !== '' ? $slug : $title, '-', true);

        $error = match (true) {
            $title === '' || mb_strlen($title) > 150              => 'Please enter a title of up to 150 characters.',
            $content === ''                                       => 'Please write the page text.',
            !preg_match('/^[a-z0-9][a-z0-9_-]{0,149}$/', $slug)   => 'Please enter a page link using English letters, numbers and dashes, such as about-us.',
            in_array($slug, EntrepreneurModel::SYSTEM_SLUGS, true),
            $model->slugTaken($slug, $id),
            (new EntrepreneurModel())->where('slug', $slug)->countAllResults() > 0
                                                                  => "The link \"{$slug}\" is already used. Please choose another one.",
            default                                               => null,
        };
        if ($error !== null) {
            // To the form itself, not back(): another open tab must not lose the text
            return redirect()->to($existing ? "/admin/pages/{$id}/edit" : '/admin/pages/create')->withInput()->with('error', $error);
        }

        $data = [
            'title'     => $title,
            'slug'      => $slug,
            'content'   => $content,
            'is_active' => $this->request->getPost('is_active') ? 1 : 0,
        ];
        $existing ? $model->update($id, $data) : $model->insert($data);

        return redirect()->to('/admin/pages')->with('success', 'Page saved.');
    }

    private function find(int $id): ?array
    {
        $model = new PageModel();
        return $model->ready() ? $model->find($id) : null;
    }

    private function notFound()
    {
        return redirect()->to('/admin/pages')->with('error', 'Page not found.');
    }
}
