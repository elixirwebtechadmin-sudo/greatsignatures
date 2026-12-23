<?php

namespace App\Controllers\Admin;

/** Admin > Enquiries: messages sent from the profile forms */
class EnquiryAdminController extends AdminBaseController
{
    protected string $activeMenu = 'enquiries';

    public function index()
    {
        $db    = db_connect();
        $ready = $db->tableExists('enquiries');
        $kind  = in_array($this->request->getGet('kind'), ['business', 'suggest'], true) ? $this->request->getGet('kind') : '';
        $rows  = [];
        if ($ready) {
            $q = $db->table('enquiries e')->select('e.*, p.name AS profile_name, p.slug AS profile_slug')
                ->join('entrepreneurs p', 'p.id = e.entrepreneur_id', 'left')->orderBy('e.id', 'DESC');
            if ($kind !== '') {
                $q->where('e.kind', $kind);
            }
            $rows = $q->get(300)->getResultArray();
        }
        return $this->adminView('admin/enquiries/index', ['ready' => $ready, 'rows' => $rows, 'kind' => $kind]);
    }

    public function read(int $id)
    {
        if (db_connect()->tableExists('enquiries')) {
            db_connect()->table('enquiries')->where('id', $id)->update(['is_read' => (int) (bool) $this->request->getPost('read')]);
        }
        return redirect()->back();
    }

    public function delete(int $id)
    {
        if (db_connect()->tableExists('enquiries')) {
            db_connect()->table('enquiries')->where('id', $id)->delete();
        }
        return redirect()->back()->with('success', 'Message deleted.');
    }
}
