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
            // Fresh news for this page: fetch its feeds now if not done in the last 10 minutes
            try {
                (new \App\Libraries\FeedImporter())->importCategory($category, 600);
            } catch (\Throwable $e) {
                log_message('error', 'News page fetch failed: ' . $e->getMessage());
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
        ] + $this->footerData());
    }

    /** GET /news/read/{id}/{headline} — one article's page: headline, photo, summary and credit */
    public function read(int $id)
    {
        $article = (new NewsFeedModel())->find($id);
        if (!$article) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }

        $feed = (new FeedSourceModel())->where('category', $article['category'])->where('is_active', 1)->first();

        return view('front/news_article', [
            'nav'         => (new NavMenuModel())->getTree(),
            'article'     => $article,
            'categoryUrl' => $feed ? FeedSourceModel::categoryUrl($feed) : null,
            'related'     => (new NewsFeedModel())->where('id !=', $id)->getLatest((string) $article['category'], 6),
        ] + $this->footerData());
    }

    private function footerData(): array
    {
        return [
            'footer'       => (new FooterMenuModel())->getTree(),
            'footerBrand'  => (new FooterBrandModel())->getSingleton(),
            'footerSocial' => (new FooterSocialModel())->getActive(),
            'footerLegal'  => (new FooterLegalModel())->getActive(),
        ];
    }
}
