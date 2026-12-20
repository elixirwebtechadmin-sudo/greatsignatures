<?php

namespace App\Controllers;

use App\Models\FeedSourceModel;
use App\Models\FooterBrandModel;
use App\Models\FooterLegalModel;
use App\Models\FooterMenuModel;
use App\Models\FooterSocialModel;
use App\Models\NavMenuModel;
use App\Models\NewsFeedModel;

class News extends BaseController
{
    /** GET /news and GET /news/{category} */
    public function index(?string $slug = null)
    {
        $category = null;
        if ($slug !== null) {
            $category = (new FeedSourceModel())->findCategoryBySlug($slug);
            if ($category === null) {
                throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
            }
        }

        $model = new NewsFeedModel();
        if ($category !== null) {
            $model->where('category', $category);
        }

        return view('front/news', [
            'nav'          => (new NavMenuModel())->getTree(),
            'category'     => $category,
            'articles'     => $model->orderBy('pub_date', 'DESC')->orderBy('id', 'DESC')->paginate(24),
            'pager'        => $model->pager,
            'footer'       => (new FooterMenuModel())->getTree(),
            'footerBrand'  => (new FooterBrandModel())->getSingleton(),
            'footerSocial' => (new FooterSocialModel())->getActive(),
            'footerLegal'  => (new FooterLegalModel())->getActive(),
        ]);
    }
}
