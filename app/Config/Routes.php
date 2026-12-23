<?php

use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */
// $routes->get('/', 'Home::index');
// $routes->get('profile', 'Home::profile');
// $routes->get('news/import', 'NewsImport::importFeeds');


/** @var RouteCollection $routes */

// ---------- Framework default routing config ----------
$routes->setDefaultNamespace('App\Controllers');
$routes->setDefaultController('Home');
$routes->setDefaultMethod('index');
$routes->setTranslateURIDashes(false);
$routes->setAutoRoute(false); // keep this false — we define every route explicitly below for security

// ---------- Public front-end ----------
$routes->get('/', 'Home::index');
$routes->get('unique-profiles', 'EntrepreneurPublic::list');
$routes->get('business-profiles', 'EntrepreneurPublic::oldList');
$routes->get('entrepreneurs', 'EntrepreneurPublic::oldList');
$routes->get('entrepreneur/([a-zA-Z0-9_-]+)', 'EntrepreneurPublic::oldUrl/$1');
// ---------- Admin auth ----------
$routes->get('admin/login', 'Admin\AuthController::login');
$routes->post('admin/login', 'Admin\AuthController::attemptLogin');
$routes->get('admin/logout', 'Admin\AuthController::logout');

// ---------- Admin module (all guarded by the admin-auth filter) ----------
$routes->group('admin', ['filter' => ['adminauth', 'imageuploads']], static function ($routes) {

    $routes->get('/', 'Admin\DashboardController::index');

    // Business profiles
    $routes->get('entrepreneurs', 'Admin\EntrepreneurController::index');
    $routes->get('entrepreneurs/create', 'Admin\EntrepreneurController::create');
    $routes->post('entrepreneurs/store', 'Admin\EntrepreneurController::store');
    $routes->get('entrepreneurs/(:num)/edit', 'Admin\EntrepreneurController::edit/$1');
    $routes->post('entrepreneurs/(:num)/update', 'Admin\EntrepreneurController::update/$1');
    $routes->post('entrepreneurs/(:num)/delete', 'Admin\EntrepreneurController::delete/$1');

    // News articles written by the team
    $routes->get('my-news', 'Admin\OwnNewsController::index');
    $routes->get('my-news/create', 'Admin\OwnNewsController::create');
    $routes->post('my-news/store', 'Admin\OwnNewsController::store');
    $routes->get('my-news/(:num)/edit', 'Admin\OwnNewsController::edit/$1');
    $routes->post('my-news/(:num)/update', 'Admin\OwnNewsController::update/$1');
    $routes->post('my-news/(:num)/delete', 'Admin\OwnNewsController::delete/$1');

    // Messages from the profile forms
    $routes->get('enquiries', 'Admin\EnquiryAdminController::index');
    $routes->post('enquiries/(:num)/read', 'Admin\EnquiryAdminController::read/$1');
    $routes->post('enquiries/(:num)/delete', 'Admin\EnquiryAdminController::delete/$1');

    // "Special reports" box on the homepage
    $routes->get('special-report', 'Admin\SpecialReportController::index');
    $routes->post('special-report/update', 'Admin\SpecialReportController::update');

    // Boxes under the World Days strip
    $routes->get('event-boxes', 'Admin\EventBoxController::index');
    $routes->post('event-boxes/store', 'Admin\EventBoxController::store');
    $routes->post('event-boxes/(:num)/update', 'Admin\EventBoxController::update/$1');
    $routes->post('event-boxes/(:num)/delete', 'Admin\EventBoxController::delete/$1');

    // International days calendar
    $routes->get('world-days', 'Admin\WorldDayController::index');
    $routes->post('world-days/store', 'Admin\WorldDayController::store');
    $routes->post('world-days/(:num)/update', 'Admin\WorldDayController::update/$1');
    $routes->post('world-days/(:num)/delete', 'Admin\WorldDayController::delete/$1');

    // What Layout Row 1 and 2 show
    $routes->post('home-articles/sources', 'Admin\HomeArticleController::sources');

    // Own password
    $routes->get('account/password', 'Admin\AccountController::password');
    $routes->post('account/password/update', 'Admin\AccountController::passwordUpdate');

    // Automatic News menu on/off
    $routes->post('nav-menu/news-menu', 'Admin\NavMenuController::newsMenu');

    // Logo, top bar, profile banner
    $routes->get('site-settings', 'Admin\SiteSettingsController::index');
    $routes->post('site-settings/update', 'Admin\SiteSettingsController::update');

    // Country tabs at the top of every page
    $routes->get('regions', 'Admin\RegionController::index');
    $routes->get('regions/create', 'Admin\RegionController::create');
    $routes->post('regions/store', 'Admin\RegionController::store');
    $routes->get('regions/(:num)/edit', 'Admin\RegionController::edit/$1');
    $routes->post('regions/(:num)/update', 'Admin\RegionController::update/$1');
    $routes->post('regions/(:num)/delete', 'Admin\RegionController::delete/$1');
    $routes->post('regions/(:num)/feeds', 'Admin\RegionController::addFeed/$1');
    $routes->post('regions/(:num)/feeds/(:num)/delete', 'Admin\RegionController::deleteFeed/$1/$2');

    // Database updates, for hosting without a command line
    $routes->post('database/update', 'Admin\DatabaseController::update');

    // Text pages (privacy policy, terms, about us...)
    $routes->get('pages', 'Admin\PageController::index');
    $routes->get('pages/create', 'Admin\PageController::create');
    $routes->post('pages/store', 'Admin\PageController::store');
    $routes->post('pages/restore', 'Admin\PageController::restore');
    $routes->get('pages/(:num)/edit', 'Admin\PageController::edit/$1');
    $routes->post('pages/(:num)/update', 'Admin\PageController::update/$1');
    $routes->post('pages/(:num)/delete', 'Admin\PageController::delete/$1');

    // Home page articles
    $routes->get('home-articles', 'Admin\HomeArticleController::index');
    $routes->get('home-articles/create', 'Admin\HomeArticleController::create');
    $routes->post('home-articles/store', 'Admin\HomeArticleController::store');
    $routes->get('home-articles/(:num)/edit', 'Admin\HomeArticleController::edit/$1');
    $routes->post('home-articles/(:num)/update', 'Admin\HomeArticleController::update/$1');
    $routes->post('home-articles/(:num)/delete', 'Admin\HomeArticleController::delete/$1');

    // Banners
    $routes->get('banners', 'Admin\BannerController::index');
    $routes->get('banners/create', 'Admin\BannerController::create');
    $routes->post('banners/store', 'Admin\BannerController::store');
    $routes->get('banners/(:num)/edit', 'Admin\BannerController::edit/$1');
    $routes->post('banners/(:num)/update', 'Admin\BannerController::update/$1');
    $routes->post('banners/(:num)/delete', 'Admin\BannerController::delete/$1');

    // Hero banners (homepage carousel — supports multiple slides)
    $routes->get('hero-banners', 'Admin\HeroBannerController::index');
    $routes->get('hero-banners/create', 'Admin\HeroBannerController::create');
    $routes->post('hero-banners/store', 'Admin\HeroBannerController::store');
    $routes->get('hero-banners/(:num)/edit', 'Admin\HeroBannerController::edit/$1');
    $routes->post('hero-banners/(:num)/update', 'Admin\HeroBannerController::update/$1');
    $routes->post('hero-banners/(:num)/delete', 'Admin\HeroBannerController::delete/$1');
    $routes->post('hero-banners/(:num)/toggle-status', 'Admin\HeroBannerController::toggleStatus/$1');

    // Homepage singleton settings (promo / call widget / footer brand)
    $routes->get('settings/promo', 'Admin\SettingsController::promo');
    $routes->post('settings/promo/update', 'Admin\SettingsController::promoUpdate');
    $routes->get('settings/call-widget', 'Admin\SettingsController::callWidget');
    $routes->post('settings/call-widget/update', 'Admin\SettingsController::callWidgetUpdate');

    // Footer brand block + social links + legal links
    $routes->get('settings/footer-brand', 'Admin\SettingsController::footerBrand');
    $routes->post('settings/footer-brand/update', 'Admin\SettingsController::footerBrandUpdate');
    $routes->post('settings/footer-brand/social/store', 'Admin\SettingsController::socialStore');
    $routes->post('settings/footer-brand/social/(:num)/update', 'Admin\SettingsController::socialUpdate/$1');
    $routes->post('settings/footer-brand/social/(:num)/delete', 'Admin\SettingsController::socialDelete/$1');
    $routes->post('settings/footer-brand/legal/store', 'Admin\SettingsController::legalStore');
    $routes->post('settings/footer-brand/legal/(:num)/update', 'Admin\SettingsController::legalUpdate/$1');
    $routes->post('settings/footer-brand/legal/(:num)/delete', 'Admin\SettingsController::legalDelete/$1');

    // Nav menu
    $routes->get('nav-menu', 'Admin\NavMenuController::index');
    $routes->get('nav-menu/create', 'Admin\NavMenuController::create');
    $routes->post('nav-menu/store', 'Admin\NavMenuController::store');
    $routes->get('nav-menu/(:num)/edit', 'Admin\NavMenuController::edit/$1');
    $routes->post('nav-menu/(:num)/update', 'Admin\NavMenuController::update/$1');
    $routes->post('nav-menu/(:num)/delete', 'Admin\NavMenuController::delete/$1');

    // Footer menu (columns + links)
    $routes->get('footer-menu', 'Admin\FooterMenuController::index');
    $routes->get('footer-menu/groups/create', 'Admin\FooterMenuController::createGroup');
    $routes->post('footer-menu/groups/store', 'Admin\FooterMenuController::storeGroup');
    $routes->get('footer-menu/groups/(:num)/edit', 'Admin\FooterMenuController::editGroup/$1');
    $routes->post('footer-menu/groups/(:num)/update', 'Admin\FooterMenuController::updateGroup/$1');
    $routes->post('footer-menu/groups/(:num)/delete', 'Admin\FooterMenuController::deleteGroup/$1');
    $routes->get('footer-menu/items/create', 'Admin\FooterMenuController::createItem');
    $routes->post('footer-menu/items/store', 'Admin\FooterMenuController::storeItem');
    $routes->get('footer-menu/items/(:num)/edit', 'Admin\FooterMenuController::editItem/$1');
    $routes->post('footer-menu/items/(:num)/update', 'Admin\FooterMenuController::updateItem/$1');
    $routes->post('footer-menu/items/(:num)/delete', 'Admin\FooterMenuController::deleteItem/$1');

    // RSS Feed sources
    $routes->get('feeds', 'Admin\FeedController::index');
    $routes->get('feeds/create', 'Admin\FeedController::create');
    $routes->post('feeds/store', 'Admin\FeedController::store');
    $routes->get('feeds/(:num)/edit', 'Admin\FeedController::edit/$1');
    $routes->post('feeds/(:num)/update', 'Admin\FeedController::update/$1');
    $routes->post('feeds/(:num)/delete', 'Admin\FeedController::delete/$1');
    $routes->post('feeds/(:num)/fetch', 'Admin\FeedController::fetchNow/$1');
});

// ---------- News ----------
$routes->get('news/import', 'NewsImport::importFeeds'); // must stay above news/{category}
$routes->get('news', 'News::index');
$routes->get('news/read/(:num)', 'News::read/$1');
$routes->get('news/read/(:num)/([a-z0-9-]+)', 'News::read/$1');
$routes->get('news/([a-zA-Z0-9_-]+)', 'News::index/$1');

$routes->get('world-days', 'WorldDaysPage::index');
$routes->get('suggest-a-profile', 'WorldDaysPage::suggest');
$routes->post('enquiry', 'EnquiryController::send', ['filter' => 'csrf']);

// ---------- Business profiles and text pages: greatsignatures.com/sumit, /privacy-policy ----------
// KEEP THIS LAST. It matches any single word, so every other page must be defined above it.
$routes->get('([a-zA-Z0-9_-]+)', 'EntrepreneurPublic::view/$1');

