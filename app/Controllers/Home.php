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
            'grid1'    => $this->row('grid1', 'row1_source'),
            'grid2'    => $this->row('grid2', 'row2_source'),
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

    /**
     * A layout row shows the articles typed in the admin panel, or, when a news
     * category is chosen for it, the 3 newest articles of that category.
     */
    private function row(string $section, string $setting): array
    {
        $category = (string) \App\Libraries\SiteInfo::get($setting);
        if ($category !== '') {
            $news = (new NewsFeedModel())->getLatest($category, 3);
            if (count($news) >= 3) {
                return array_map(static fn ($a) => [
                    'title'       => $a['title'],
                    'image'       => $a['image_url'],
                    'description' => mb_strimwidth((string) $a['description'], 0, 260, '…'),
                    'link_url'    => NewsFeedModel::articlePath($a),
                    'link_text'   => 'Read more',
                ], $news);
            }
        }
        return (new HomeArticleModel())->getSection($section);
    }
}
