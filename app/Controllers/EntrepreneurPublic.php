<?php

namespace App\Controllers;

use App\Models\NavMenuModel;
use App\Models\EntrepreneurModel;
use App\Models\PageModel;
use App\Models\FooterMenuModel;
use App\Models\FooterBrandModel;
use App\Models\FooterSocialModel;
use App\Models\FooterLegalModel;

class EntrepreneurPublic extends BaseController
{
    private function footerData(): array
    {
        return [
            'footer'       => (new FooterMenuModel())->getTree(),
            'footerBrand'  => (new FooterBrandModel())->getSingleton(),
            'footerSocial' => (new FooterSocialModel())->getActive(),
            'footerLegal'  => (new FooterLegalModel())->getActive(),
        ];
    }

    /** GET /entrepreneurs and /business-profiles — old addresses of the list */
    public function oldList()
    {
        return redirect()->to('/unique-profiles', 301);
    }

    /** GET /unique-profiles — directory listing */
    public function list()
    {
        $data = array_merge([
            'nav'           => (new NavMenuModel())->getTree(),
            'entrepreneurs' => (new EntrepreneurModel())->where('is_active', 1)->orderBy('sort_order', 'ASC')->findAll(),
        ], $this->footerData());
        return view('front/profile_list', $data);
    }

    /** GET /entrepreneur/{slug} — old address, forwards to the short one */
    public function oldUrl(string $slug)
    {
        return redirect()->to('/' . $slug, 301);
    }

    /** GET /{slug} — a text page such as /privacy-policy, or a profile such as /sumit */
    public function view(string $slug)
    {
        $page = (new PageModel())->findPublic($slug);
        if ($page) {
            return view('front/page', ['nav' => (new NavMenuModel())->getTree(), 'page' => $page] + $this->footerData());
        }

        $entrepreneur = (new EntrepreneurModel())->getFullProfile($slug);
        if (!$entrepreneur) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }

        $data = array_merge([
            'nav'          => (new NavMenuModel())->getTree(),
            'entrepreneur' => $entrepreneur,
        ], $this->footerData());
        return view('front/profile', $data);
    }
}
