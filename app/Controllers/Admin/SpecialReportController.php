<?php

namespace App\Controllers\Admin;

use App\Libraries\AdminUpload;

/** Admin > Special Report: the "Special reports" box on the homepage */
class SpecialReportController extends AdminBaseController
{
    protected string $activeMenu = 'special_report';

    public function index()
    {
        $db    = db_connect();
        $ready = $db->tableExists('special_report');
        return $this->adminView('admin/special_report/index', [
            'ready'      => $ready,
            'report'     => $ready ? ($db->table('special_report')->where('id', 1)->get()->getRowArray() ?? []) : [],
            'categories' => array_values(array_unique(array_column((new \App\Models\FeedSourceModel())->where('is_active', 1)->orderBy('category')->findAll(), 'category'))),
            'preview'    => \App\Libraries\SpecialReport::get(),
        ]);
    }

    public function update()
    {
        $db = db_connect();
        if (!$db->tableExists('special_report')) {
            return redirect()->to('/admin/special-report');
        }
        $old   = $db->table('special_report')->where('id', 1)->get()->getRowArray() ?? [];
        $field = fn (string $f, int $max) => mb_substr(trim((string) $this->request->getPost($f)), 0, $max);

        $source     = (string) $this->request->getPost('source');
        $categories = array_column((new \App\Models\FeedSourceModel())->findAll(), 'category');
        $link       = $field('link', 500);
        $data = [
            'is_active'  => $this->request->getPost('is_active') ? 1 : 0,
            'source'     => $source === '*' || in_array($source, $categories, true) ? $source : '',
            'label'      => $field('label', 150),
            'title'      => $field('title', 255),
            'link'       => $link,
            'points'     => mb_substr(trim((string) $this->request->getPost('points')), 0, 5000),
            'updated_at' => date('Y-m-d H:i:s'),
        ];
        $error = match (true) {
            $data['source'] === '' && $data['title'] === '' => 'Please enter a heading, or choose news to fill the box automatically.',
            $link !== '' && !preg_match('~^(https?://|/)~i', $link) => 'The heading link must start with https:// or with / for a page of this site.',
            default => null,
        };
        if ($error !== null) {
            return redirect()->to('/admin/special-report')->withInput()->with('error', $error);
        }

        $image = $this->request->getPost('remove_image') ? null : (AdminUpload::chosen($this->request->getPost('image_existing'), 'articles') ?? ($old['image'] ?? null));
        $data['image'] = AdminUpload::handle($this->request->getFile('image'), 'articles', $image);

        $table = $db->table('special_report');
        $old ? $table->where('id', 1)->update($data) : $table->insert($data + ['id' => 1]);
        return redirect()->to('/admin/special-report')->with('success', 'Special report saved.');
    }
}
