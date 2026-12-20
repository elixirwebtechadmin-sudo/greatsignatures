<?php

namespace App\Controllers\Admin;

use App\Models\HeroBannerModel;
use App\Models\PromoStripModel;
use App\Models\CallWidgetModel;
use App\Libraries\AdminUpload;

/**
 * Manages the three "singleton" homepage sections: hero banner, promo strip,
 * and the floating call widget. Each is a single row that gets edited in place.
 */
class SettingsController extends AdminBaseController
{
    protected string $activeMenu = 'settings';

    public function hero()
    {
        $hero = (new HeroBannerModel())->getSingleton();
        return $this->adminView('admin/settings/hero', ['hero' => $hero]);
    }

    public function heroUpdate()
    {
        $model = new HeroBannerModel();
        $existing = $model->getSingleton();

        $image = AdminUpload::handle($this->request->getFile('image'), 'hero', $existing['image'] ?? null);

        $model->saveSingleton([
            'tag'           => $this->request->getPost('tag'),
            'headline'      => $this->request->getPost('headline'),
            'stat1'         => $this->request->getPost('stat1'),
            'stat2'         => $this->request->getPost('stat2'),
            'cta_text'      => $this->request->getPost('cta_text'),
            'cta_link'      => $this->request->getPost('cta_link'),
            'hashtag'       => $this->request->getPost('hashtag'),
            'footnote'      => $this->request->getPost('footnote'),
            'image'         => $image,
            'badge_eyebrow' => $this->request->getPost('badge_eyebrow'),
            'badge_name'    => $this->request->getPost('badge_name'),
            'badge_name2'   => $this->request->getPost('badge_name2'),
            'is_active'     => $this->request->getPost('is_active') ? 1 : 0,
        ]);

        return redirect()->to('/admin/settings/hero')->with('success', 'Hero banner updated.');
    }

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
}
