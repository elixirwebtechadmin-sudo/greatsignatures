<?php

namespace App\Controllers\Admin;

use App\Libraries\AdminUpload;
use App\Libraries\SiteInfo;

/** Logo, site name, top bar contact details and the banner above business profiles */
class SiteSettingsController extends AdminBaseController
{
    protected string $activeMenu = 'site';

    public function index()
    {
        return $this->adminView('admin/site/settings', [
            'ready'    => db_connect()->tableExists('site_settings'),
            'settings' => SiteInfo::get(),
        ]);
    }

    public function update()
    {
        $db = db_connect();
        if (!$db->tableExists('site_settings')) {
            return redirect()->to('/admin/site-settings');
        }

        $old   = SiteInfo::get();
        $name  = trim((string) $this->request->getPost('site_name'));
        $email = trim((string) $this->request->getPost('top_email'));
        $phone = trim((string) $this->request->getPost('top_phone'));
        $text  = trim((string) $this->request->getPost('sig_banner_text'));

        $error = match (true) {
            $name === '' || mb_strlen($name) > 100                       => 'Please enter the website name, up to 100 characters.',
            $email !== '' && !filter_var($email, FILTER_VALIDATE_EMAIL)  => 'Please enter a valid email address, or leave it empty.',
            $phone !== '' && !preg_match('/^\+?[0-9 ()-]{6,25}$/', $phone) => 'Please enter the phone number using digits, spaces, + ( ) or -, or leave it empty.',
            mb_strlen($text) > 255                                       => 'The banner text can be up to 255 characters.',
            default                                                      => null,
        };
        if ($error !== null) {
            return redirect()->to('/admin/site-settings')->withInput()->with('error', $error);
        }

        $logo = $this->request->getPost('remove_logo') ? null : $old['logo'];
        $data = [
            'site_name'          => $name,
            'logo'               => AdminUpload::handle($this->request->getFile('logo'), 'site', $logo),
            'top_email'          => $email,
            'top_phone'          => $phone,
            'sig_banner_text'    => $text,
            'sig_banner_image'   => AdminUpload::handle($this->request->getFile('sig_banner_image'), 'site', $old['sig_banner_image']),
            'sig_banner_opacity' => max(5, min(100, (int) $this->request->getPost('sig_banner_opacity'))),
            'sig_banner_active'  => $this->request->getPost('sig_banner_active') ? 1 : 0,
            'updated_at'         => date('Y-m-d H:i:s'),
        ];

        $table = $db->table('site_settings');
        $table->where('id', 1)->countAllResults() ? $db->table('site_settings')->where('id', 1)->update($data) : $table->insert($data + ['id' => 1]);
        SiteInfo::forget();

        return redirect()->to('/admin/site-settings')->with('success', 'Site settings saved.');
    }
}
