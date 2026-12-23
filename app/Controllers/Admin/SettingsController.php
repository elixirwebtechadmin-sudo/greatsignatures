<?php

namespace App\Controllers\Admin;

use App\Models\PromoStripModel;
use App\Models\CallWidgetModel;
use App\Models\FooterBrandModel;
use App\Models\FooterSocialModel;
use App\Models\FooterLegalModel;
use App\Libraries\AdminUpload;

/**
 * Manages the "singleton" homepage sections: promo strip, the floating
 * call widget, and the footer brand block. Each is a single row that
 * gets edited in place.
 *
 * (Hero banners moved to their own CRUD module — see HeroBannerController —
 * since the homepage now supports multiple hero slides, not just one.)
 */
class SettingsController extends AdminBaseController
{
    protected string $activeMenu = 'settings';

    public function promo()
    {
        $promo = (new PromoStripModel())->getSingleton();
        return $this->adminView('admin/settings/promo', ['promo' => $promo]);
    }

    public function promoUpdate()
    {
        (new PromoStripModel())->saveSingleton([
            'icon'        => $this->request->getPost('icon'),
            'text'        => $this->request->getPost('text'),
            'button_text' => $this->request->getPost('button_text'),
            'button_link' => $this->request->getPost('button_link'),
            'is_active'   => $this->request->getPost('is_active') ? 1 : 0,
        ]);

        return redirect()->to('/admin/settings/promo')->with('success', 'Promo strip updated.');
    }

    public function callWidget()
    {
        $call = (new CallWidgetModel())->getSingleton();
        return $this->adminView('admin/settings/call_widget', ['call' => $call]);
    }

    public function callWidgetUpdate()
    {
        (new CallWidgetModel())->saveSingleton([
            'icon'      => $this->request->getPost('icon'),
            'title'     => $this->request->getPost('title'),
            'phone'     => $this->request->getPost('phone'),
            'timing'    => $this->request->getPost('timing'),
            'is_active' => $this->request->getPost('is_active') ? 1 : 0,
        ]);

        return redirect()->to('/admin/settings/call-widget')->with('success', 'Call widget updated.');
    }

    // ---------------- Footer brand block ----------------

    public function footerBrand()
    {
        $data = [
            'brand'  => (new FooterBrandModel())->getSingleton(),
            'social' => (new FooterSocialModel())->orderBy('sort_order', 'ASC')->findAll(),
            'legal'  => (new FooterLegalModel())->orderBy('sort_order', 'ASC')->findAll(),
        ];
        return $this->adminView('admin/settings/footer_brand', $data);
    }

    public function footerBrandUpdate()
    {
        $data = [
            'name'            => $this->request->getPost('name'),
            'highlight'       => $this->request->getPost('highlight'),
            'tagline'         => $this->request->getPost('tagline'),
            'newsletter_text' => $this->request->getPost('newsletter_text'),
            'email'           => $this->request->getPost('email'),
        ];
        if (db_connect()->fieldExists('copyright', 'footer_brand')) {
            $data['copyright'] = mb_substr(trim((string) $this->request->getPost('copyright')), 0, 255);
        }
        (new FooterBrandModel())->saveSingleton($data);

        return redirect()->to('/admin/settings/footer-brand')->with('success', 'Footer brand block updated.');
    }

    // ---------------- Footer social links ----------------

    public function socialStore()
    {
        (new FooterSocialModel())->insert([
            'label'      => $this->request->getPost('label'),
            'short'      => $this->request->getPost('short'),
            'link'       => $this->request->getPost('link') ?: '#',
            'sort_order' => (int) $this->request->getPost('sort_order'),
            'is_active'  => $this->request->getPost('is_active') ? 1 : 0,
        ]);
        return redirect()->to('/admin/settings/footer-brand')->with('success', 'Social link added.');
    }

    public function socialUpdate(int $id)
    {
        (new FooterSocialModel())->update($id, [
            'label'      => $this->request->getPost('label'),
            'short'      => $this->request->getPost('short'),
            'link'       => $this->request->getPost('link') ?: '#',
            'sort_order' => (int) $this->request->getPost('sort_order'),
            'is_active'  => $this->request->getPost('is_active') ? 1 : 0,
        ]);
        return redirect()->to('/admin/settings/footer-brand')->with('success', 'Social link updated.');
    }

    public function socialDelete(int $id)
    {
        (new FooterSocialModel())->delete($id);
        return redirect()->to('/admin/settings/footer-brand')->with('success', 'Social link deleted.');
    }

    // ---------------- Footer legal links ----------------

    public function legalStore()
    {
        (new FooterLegalModel())->insert([
            'label'      => $this->request->getPost('label'),
            'link'       => $this->request->getPost('link') ?: '#',
            'sort_order' => (int) $this->request->getPost('sort_order'),
            'is_active'  => $this->request->getPost('is_active') ? 1 : 0,
        ]);
        return redirect()->to('/admin/settings/footer-brand')->with('success', 'Legal link added.');
    }

    public function legalUpdate(int $id)
    {
        (new FooterLegalModel())->update($id, [
            'label'      => $this->request->getPost('label'),
            'link'       => $this->request->getPost('link') ?: '#',
            'sort_order' => (int) $this->request->getPost('sort_order'),
            'is_active'  => $this->request->getPost('is_active') ? 1 : 0,
        ]);
        return redirect()->to('/admin/settings/footer-brand')->with('success', 'Legal link updated.');
    }

    public function legalDelete(int $id)
    {
        (new FooterLegalModel())->delete($id);
        return redirect()->to('/admin/settings/footer-brand')->with('success', 'Legal link deleted.');
    }
}
