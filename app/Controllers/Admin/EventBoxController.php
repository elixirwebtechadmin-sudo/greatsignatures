<?php

namespace App\Controllers\Admin;

/** Admin > Event Boxes: the boxes under the World Days strip on the homepage */
class EventBoxController extends AdminBaseController
{
    protected string $activeMenu = 'event_boxes';

    public function index()
    {
        $ready = db_connect()->tableExists('event_boxes');
        return $this->adminView('admin/event_boxes/index', [
            'ready' => $ready,
            'boxes' => $ready ? db_connect()->table('event_boxes')->orderBy('sort_order')->orderBy('id')->get()->getResultArray() : [],
            'edit'  => $ready && ($id = (int) $this->request->getGet('edit')) ? db_connect()->table('event_boxes')->where('id', $id)->get()->getRowArray() : null,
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

    public function delete(int $id)
    {
        if (db_connect()->tableExists('event_boxes')) {
            db_connect()->table('event_boxes')->where('id', $id)->delete();
        }
        return redirect()->to('/admin/event-boxes')->with('success', 'Box deleted.');
    }

    private function save(?int $id)
    {
        if (!db_connect()->tableExists('event_boxes')) {
            return redirect()->to('/admin/event-boxes');
        }
        $field = fn (string $f, int $max) => mb_substr(trim((string) $this->request->getPost($f)), 0, $max);
        $link  = $field('link', 500);
        $data  = [
            'title'       => $field('title', 120),
            'text'        => $field('text', 500),
            'button_text' => $field('button_text', 60),
            'link'        => $link,
            'is_active'   => $this->request->getPost('is_active') ? 1 : 0,
            'sort_order'  => (int) $this->request->getPost('sort_order'),
        ];
        $error = match (true) {
            $data['title'] === '' => 'Please enter a title.',
            $link !== '' && !preg_match('~^(https?://|/)~i', $link) => 'The link must start with https:// or with / for a page of this site.',
            default => null,
        };
        if ($error !== null) {
            return redirect()->to('/admin/event-boxes' . ($id ? '?edit=' . $id : ''))->withInput()->with('error', $error);
        }
        $table = db_connect()->table('event_boxes');
        $id ? $table->where('id', $id)->update($data) : $table->insert($data);
        return redirect()->to('/admin/event-boxes')->with('success', 'Box saved.');
    }
}
