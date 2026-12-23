<?php

namespace App\Controllers\Admin;

use App\Libraries\AdminUpload;

/** The coloured country / region tabs at the top of every page */
class RegionController extends AdminBaseController
{
    protected string $activeMenu = 'regions';

    public function index()
    {
        $ready = $this->ready();
        return $this->adminView('admin/regions/index', [
            'ready'   => $ready,
            'regions' => $ready ? db_connect()->table('regions')->orderBy('sort_order', 'ASC')->orderBy('id', 'ASC')->get()->getResultArray() : [],
        ]);
    }

    public function create()
    {
        return $this->ready() ? $this->adminView('admin/regions/form', ['region' => null]) : redirect()->to('/admin/regions');
    }

    public function edit(int $id)
    {
        $region = $this->find($id);
        return $region ? $this->adminView('admin/regions/form', ['region' => $region]) : $this->notFound();
    }

    public function store()
    {
        return $this->ready() ? $this->save(null) : redirect()->to('/admin/regions');
    }

    public function update(int $id)
    {
        $region = $this->find($id);
        return $region ? $this->save($region) : $this->notFound();
    }

    public function delete(int $id)
    {
        if (!$this->find($id)) {
            return $this->notFound();
        }
        db_connect()->table('regions')->where('id', $id)->delete();
        return redirect()->to('/admin/regions')->with('success', 'Tab deleted.');
    }

    private function save(?array $existing)
    {
        $name  = trim((string) $this->request->getPost('name'));
        $link  = trim((string) $this->request->getPost('link'));
        $color = strtolower(trim((string) $this->request->getPost('color')));

        $error = match (true) {
            $name === '' || mb_strlen($name) > 60                        => 'Please enter a name of up to 60 characters.',
            !preg_match('/^#[0-9a-f]{6}$/', $color)                      => 'Please choose a colour.',
            $link !== '' && !preg_match('~^(/|#|https?://)~i', $link)    => 'The link must start with / (a page on this site) or https:// (another website).',
            mb_strlen($link) > 500                                       => 'The link is too long.',
            default                                                      => null,
        };
        if ($error !== null) {
            return redirect()->to($existing ? '/admin/regions/' . $existing['id'] . '/edit' : '/admin/regions/create')->withInput()->with('error', $error);
        }

        $now  = date('Y-m-d H:i:s');
        $data = [
            'name'       => $name,
            'link'       => $link,
            'color'      => $color,
            'thumb'      => AdminUpload::handle($this->request->getFile('thumb'), 'regions', $existing['thumb'] ?? null),
            'sort_order' => (int) $this->request->getPost('sort_order'),
            'is_active'  => $this->request->getPost('is_active') ? 1 : 0,
            'updated_at' => $now,
        ];
        $table = db_connect()->table('regions');
        $existing ? $table->where('id', $existing['id'])->update($data) : $table->insert($data + ['created_at' => $now]);

        return redirect()->to('/admin/regions')->with('success', 'Tab saved.');
    }

    private function find(int $id): ?array
    {
        return $this->ready() ? db_connect()->table('regions')->where('id', $id)->get()->getRowArray() : null;
    }

    private function ready(): bool
    {
        return db_connect()->tableExists('regions');
    }

    private function notFound()
    {
        return redirect()->to('/admin/regions')->with('error', 'Tab not found.');
    }
}
