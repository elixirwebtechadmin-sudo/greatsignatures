<?php

namespace App\Controllers;

use App\Models\NewsFeedModel;
use App\Models\NavMenuModel;
use App\Models\HeroBannerModel;
use App\Models\PromoStripModel;
use App\Models\CallWidgetModel;
use App\Models\HomeArticleModel;
use App\Models\BannerModel;
use App\Models\FooterMenuModel;
use App\Models\FooterBrandModel;
use App\Models\FooterSocialModel;
use App\Models\FooterLegalModel;

class Home extends BaseController
{
    public function index()
    {
        $bannerModel = new BannerModel();
          $feeds = (new NewsFeedModel())->getAll();

        $data = [
            'nav'      => (new NavMenuModel())->getTree(),
            'heroSlides' => (new HeroBannerModel())->getActive(),
            'promo'    => (new PromoStripModel())->getSingleton(),
            'call'     => (new CallWidgetModel())->getSingleton(),
            'grid1'    => (new HomeArticleModel())->getSection('grid1'),
            'grid2'    => (new HomeArticleModel())->getSection('grid2'),
            'feeds'    => $feeds,
            'banners'  => [
                'wtm_event'       => $bannerModel->getBySlot('wtm_event'),
                'retail_expo'     => $bannerModel->getBySlot('retail_expo'),
                'directory_left'  => $bannerModel->getBySlot('directory_left'),
                'directory_right' => $bannerModel->getBySlot('directory_right'),
                'awards_2023'     => $bannerModel->getBySlot('awards_2023'),
            ],
            'footer'       => (new FooterMenuModel())->getTree(),
            'footerBrand'  => (new FooterBrandModel())->getSingleton(),
            'footerSocial' => (new FooterSocialModel())->getActive(),
            'footerLegal'  => (new FooterLegalModel())->getActive(),
        ];

        return view('front/index', $data);
    }
}
