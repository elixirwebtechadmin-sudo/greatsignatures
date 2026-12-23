<?php

namespace App\Controllers;

use App\Models\FooterBrandModel;
use App\Models\FooterLegalModel;
use App\Models\FooterMenuModel;
use App\Models\FooterSocialModel;
use App\Models\NavMenuModel;

class WorldDaysPage extends BaseController
{
    /** GET /world-days — calendar of international days */
    public function index()
    {
        return view('front/world_days', $this->layout());
    }

    /** GET /suggest-a-profile — the "Suggest a Profile, Get Paid" form on its own page */
    public function suggest()
    {
        return view('front/suggest', $this->layout());
    }

    private function layout(): array
    {
        return [
            'nav'          => (new NavMenuModel())->getTree(),
            'footer'       => (new FooterMenuModel())->getTree(),
            'footerBrand'  => (new FooterBrandModel())->getSingleton(),
            'footerSocial' => (new FooterSocialModel())->getActive(),
            'footerLegal'  => (new FooterLegalModel())->getActive(),
        ];
    }
}
