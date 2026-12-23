<?php

namespace App\Controllers\Admin;

/** Admin > World Days: the international days calendar */
class WorldDayController extends AdminBaseController
{
    protected string $activeMenu = 'world_days';

    public function index()
    {
        $ready = $this->ready();
        return $this->adminView('admin/world_days/index', [
            'ready' => $ready,
            'days'  => $ready ? db_connect()->table('world_days')->orderBy('month')->orderBy('day')->orderBy('id')->get()->getResultArray() : [],
            'edit'  => $ready && ($id = (int) $this->request->getGet('edit')) ? db_connect()->table('world_days')->where('id', $id)->get()->getRowArray() : null,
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
        if ($this->ready()) {
            db_connect()->table('world_days')->where('id', $id)->delete();
        }
        return redirect()->to('/admin/world-days')->with('success', 'Day deleted.');
    }

    private function save(?int $id)
    {
        if (!$this->ready()) {
            return redirect()->to('/admin/world-days');
        }
        $month = (int) $this->request->getPost('month');
        $day   = (int) $this->request->getPost('day');
        $name  = trim((string) $this->request->getPost('name'));
        $note  = trim((string) $this->request->getPost('note'));

        $error = match (true) {
            !checkdate($month, $day, 2024)              => 'Please choose a real date.',
            $name === '' || mb_strlen($name) > 200      => 'Please enter the name of the day, up to 200 characters.',
            mb_strlen($note) > 255                      => 'The note can be up to 255 characters.',
            default                                     => null,
        };
        if ($error !== null) {
            return redirect()->to('/admin/world-days' . ($id ? '?edit=' . $id : ''))->withInput()->with('error', $error);
        }

        $data = ['month' => $month, 'day' => $day, 'name' => $name, 'note' => $note, 'is_active' => $this->request->getPost('is_active') ? 1 : 0];
        $table = db_connect()->table('world_days');
        $id ? $table->where('id', $id)->update($data) : $table->insert($data);

        return redirect()->to('/admin/world-days')->with('success', 'Day saved.');
    }

    private function ready(): bool
    {
        return db_connect()->tableExists('world_days');
    }
}
