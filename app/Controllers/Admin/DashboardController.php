<?php

namespace App\Controllers\Admin;

use App\Models\EntrepreneurModel;
use App\Models\HomeArticleModel;
use App\Models\BannerModel;
use App\Models\NavMenuModel;
use App\Models\FeedSourceModel;

class DashboardController extends AdminBaseController
{
    protected string $activeMenu = 'dashboard';

    public function index()
    {
        $data = [
            'entrepreneurCount' => (new EntrepreneurModel())->countAll(),
            'articleCount'      => (new HomeArticleModel())->countAll(),
            'bannerCount'       => (new BannerModel())->countAll(),
            'navCount'          => (new NavMenuModel())->countAll(),
            'feedCount'         => (new FeedSourceModel())->countAll(),
            'pendingUpdates'    => DatabaseController::pending(),
        ];
        return $this->adminView('admin/dashboard', $data);
    }
}
