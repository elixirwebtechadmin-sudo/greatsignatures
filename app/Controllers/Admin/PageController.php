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
        // Coming from "+ Page content" on a footer or menu link
        $from = [];
        foreach (['footer_item', 'nav_item'] as $type) {
            if ($id = (int) $this->request->getGet($type)) {
                $from = ['type' => $type, 'id' => $id];
            }
        }
        return $this->adminView('admin/pages/form', [
            'page'    => $page,
            'from'    => $from,
            'prefill' => $page ? [] : ['title' => (string) $this->request->getGet('title'), 'slug' => (string) $this->request->getGet('slug')],
        ]);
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
            $back = '/admin/pages/create';
            if (in_array($this->request->getPost('from_type'), ['footer_item', 'nav_item'], true)) {
                $back .= '?' . http_build_query([$this->request->getPost('from_type') => (int) $this->request->getPost('from_id')]);
            }
            return redirect()->to($existing ? "/admin/pages/{$id}/edit" : $back)->withInput()->with('error', $error);
        }

        $data = [
            'title'     => $title,
            'slug'      => $slug,
            'content'   => $content,
            'is_active' => $this->request->getPost('is_active') ? 1 : 0,
        ];
        if (db_connect()->fieldExists('layout', 'pages')) {
            $layout         = (string) $this->request->getPost('layout');
            $data['layout'] = in_array($layout, ['text', 'az', 'numbered'], true) ? $layout : 'text';
        }
        $existing ? $model->update($id, $data) : $model->insert($data);

        // Made from a footer or menu link: that link now opens the page
        $tables = ['footer_item' => 'footer_menu', 'nav_item' => 'nav_menu'];
        $type   = (string) $this->request->getPost('from_type');
        if (!$existing && isset($tables[$type]) && ($itemId = (int) $this->request->getPost('from_id'))) {
            db_connect()->table($tables[$type])->where('id', $itemId)->update(['link' => '/' . $slug]);
            return redirect()->to($type === 'footer_item' ? '/admin/footer-menu' : '/admin/nav-menu')->with('success', 'Page saved, and the link now opens it.');
        }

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
