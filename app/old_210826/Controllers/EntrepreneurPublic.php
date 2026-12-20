<?php

namespace App\Controllers;

use App\Models\NavMenuModel;
use App\Models\EntrepreneurModel;

class EntrepreneurPublic extends BaseController
{
    /** GET /entrepreneurs — directory listing */
    public function list()
    {
        $data = [
            'nav'           => (new NavMenuModel())->getTree(),
            'entrepreneurs' => (new EntrepreneurModel())->where('is_active', 1)->orderBy('sort_order', 'ASC')->findAll(),
        ];
        return view('front/profile_list', $data);
    }

    /** GET /entrepreneur/{slug} — individual profile page */
    public function view(string $slug)
    {
        $entrepreneur = (new EntrepreneurModel())->getFullProfile($slug);
        if (!$entrepreneur) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }

        $data = [
            'nav'          => (new NavMenuModel())->getTree(),
            'entrepreneur' => $entrepreneur,
        ];
        return view('front/profile', $data);
    }
}
