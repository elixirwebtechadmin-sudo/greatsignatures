<?php
// Dynamic data comes from Home::index() — see app/Controllers/Home.php
// Layout follows the Business Times UK design file (1440 px wide).
$wtmBanner      = $banners['wtm_event'] ?? null;
$retailBanner   = $banners['retail_expo'] ?? null;
$dirLeftBanner  = $banners['directory_left'] ?? null;
$dirRightBanner = $banners['directory_right'] ?? null;
$awardsBanner   = $banners['awards_2023'] ?? null;
$img = static fn ($path) => $path ? page_url($path) : '';

// One article card: photo, title, text and READ MORE
$card = static function (string $title, ?string $image, ?string $text, string $url, string $more = 'Read more', bool $external = false) use ($img) {
    $target = $external ? ' target="_blank" rel="noopener"' : '';
    ob_start(); ?>
    <article class="h-card">
      <a class="h-card-img" href="<?= esc($url) ?>"<?= $target ?> tabindex="-1" aria-hidden="true"><?php if ($image): ?><img src="<?= esc($img($image)) ?>" alt="" loading="lazy"><?php endif; ?></a>
      <h3><a href="<?= esc($url) ?>"<?= $target ?>><?= esc($title) ?></a></h3>
      <p><?= esc((string) $text) ?></p>
      <a class="h-more" href="<?= esc($url) ?>"<?= $target ?>><?= esc($more ?: 'Read more') ?></a>
    </article>
    <?php return ob_get_clean();
};
$banner = static function (?array $b, string $class) use ($img) {
    if (!$b) return '';
    $link = page_url($b['link_url'] ?? null);
    $pic  = '<img src="' . esc($img($b['image']), 'attr') . '" alt="' . esc((string) $b['alt_text'], 'attr') . '">';
    return '<div class="h-banner ' . $class . '">' . ($link === '#' ? $pic : '<a href="' . esc($link, 'attr') . '">' . $pic . '</a>') . '</div>';
};
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?= esc(\App\Libraries\SiteInfo::get('site_name')) ?></title>
<meta name="description" content="Business news and the stories of the people behind it.">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600;700;800&family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
<style>
  :root { --navy:#0b1440; --navy-light:#152363; --red:#e8232a; --red-dark:#c81212; --gold:#f5c400; --gray-text:#5a6072; --bg-soft:#f5f6fa; --promo-bg:#fdeaec; }
  * { box-sizing:border-box; margin:0; padding:0; }
  html { scroll-behavior:smooth; }
  body { font-family:'Roboto', Arial, sans-serif; color:#333; background:#fff; }
  a { text-decoration:none; color:inherit; }
  img { max-width:100%; display:block; }

  /* Promo strip and call box (switched on and off in the admin panel) */
  .promo-strip { display:flex; align-items:center; gap:14px; background:var(--promo-bg); padding:13px 32px; font-family:'Inter', Arial, sans-serif; }
  .promo-icon { font-size:16px; flex-shrink:0; }
  .promo-text { flex:1; font-size:14px; color:#5a2027; font-weight:500; }
  .promo-btn { background:var(--navy); color:#fff; border:none; padding:9px 18px; border-radius:20px; font-size:12.5px; font-weight:700; white-space:nowrap; flex-shrink:0; cursor:pointer; }
  .promo-close { background:none; border:none; font-size:16px; color:#8a5a60; flex-shrink:0; cursor:pointer; }
  .float-call-widget { position:fixed; right:24px; top:50%; transform:translateY(-50%); background:#fff; border-radius:14px; box-shadow:0 8px 24px rgba(0,0,0,.18); padding:16px 18px; display:flex; align-items:center; gap:12px; z-index:60; max-width:230px; font-family:'Inter', Arial, sans-serif; }
  .float-call-widget .call-icon { width:38px; height:38px; border-radius:50%; background:var(--promo-bg); display:flex; align-items:center; justify-content:center; font-size:17px; flex-shrink:0; }
  .float-call-widget .call-text { font-size:12px; color:#444; line-height:1.4; }
  .float-call-widget .call-text b { color:var(--navy); font-size:14px; display:block; }
  .float-call-widget .call-close { position:absolute; top:0; right:0; font-size:12px; color:#999; background:none; border:none; cursor:pointer; }

  /* Hero */
  .h-hero { position:relative; }
  .h-slide { display:none; position:relative; }
  .h-slide.active { display:block; }
  /* Short enough that the first articles show on screen without scrolling */
  .h-slide > img { width:100%; height:clamp(190px, 29vw, 420px); object-fit:cover; object-position:center 35%; }
  .h-hero-text { position:absolute; right:10.3%; bottom:7.5%; max-width:80%; text-align:right; font:400 clamp(26px, 5vw, 72px)/1.05 'Roboto', Arial, sans-serif; letter-spacing:-.02em; color:#333; text-shadow:0 -3px 0 rgba(253,250,250,.95); }
  .h-slide.is-text { background:var(--navy); color:#fff; padding:64px var(--side); text-align:center; }
  .h-slide.is-text .h-hero-text { position:static; max-width:none; text-align:center; color:#fff; text-shadow:none; }
  .h-slide.is-text p { margin-top:14px; font-size:20px; color:#c3cae8; }
  .h-dots { display:flex; justify-content:center; padding-top:7px; }
  .h-dots button { width:11px; height:11px; padding:0; border:0; border-radius:50%; background:#35302c; cursor:pointer; }
  .h-dots button[aria-current="true"] { background:#012258; }

  .h-wrap { max-width:1364px; margin:0 auto; padding:0 32px; }

  /* Three articles per row, divided by thin lines */
  .h-row { display:grid; grid-template-columns:repeat(3, minmax(0,1fr)); column-gap:72px; }
  .h-card { position:relative; display:grid; grid-row:span 4; grid-template-rows:subgrid; row-gap:0; }
  .h-card + .h-card::before { content:''; position:absolute; left:-36px; top:0; bottom:14px; width:1px; background:#d7d7d7; }
  .h-card-img { display:block; aspect-ratio:385/174; background:#eef0f4; overflow:hidden; }
  .h-card-img img { width:100%; height:100%; object-fit:cover; }
  .h-card h3 { margin:20px 4px 0; font:400 20.8px/29px 'Roboto', Arial, sans-serif; color:#333; }
  .h-card h3 a:hover { color:#ac0204; }
  .h-card p { margin-top:22px; font:300 14.6px/25px 'Roboto', Arial, sans-serif; color:#333; text-align:justify; }
  .h-more { justify-self:end; margin-top:22px; padding:4px 3px; font:400 16.7px/1 'Source Sans 3', Arial, sans-serif; text-transform:uppercase; color:#ac0204; }
  .h-more:hover { text-decoration:underline; text-underline-offset:3px; }
  .h-box { margin:26px -13px 0; padding:26px 13px 11px; background:#fff; box-shadow:0 0 14px rgba(0,0,0,.13); }
  .h-plain { margin-top:85px; }

  /* Banners */
  .h-banner img { width:100%; height:auto; }
  .h-banner.is-framed { margin-top:28px; border:4px solid #cfcfcf; border-width:6px 6px 4px; }
  .h-banner.is-strip { margin-top:55px; background:#e7e6e4; padding:16px 1px 13px 2px; }
  .h-banner.is-awards { margin-top:49px; }

  /* Special report */
  .h-special { margin:65px 2px 0 6px; padding:0 0 57px 17px; background:#fff; box-shadow:0 0 14px rgba(0,0,0,.13); display:grid; grid-template-columns:minmax(0,606px) minmax(0,1fr); column-gap:36px; }
  .h-special > img { width:100%; aspect-ratio:606/442; object-fit:cover; margin-top:-4px; }
  .h-special-label { margin:30px 0 0 30px; font:400 14.6px/1.2 'Source Sans 3', Arial, sans-serif; text-transform:uppercase; letter-spacing:.3px; color:#666; }
  .h-special h2 { margin:30px 30px 0 25px; font:400 29px/35px 'Source Sans 3', Arial, sans-serif; letter-spacing:.3px; color:#455bff; }
  .h-special ul { list-style:none; margin-top:24px; border-top:1px solid #dedede; }
  .h-special li { display:flex; gap:19px; padding:13px 60px 13px 0; border-bottom:1px solid #dedede; font:400 14.6px/18px 'Source Sans 3', Arial, sans-serif; letter-spacing:.2px; color:#060400; }
  .h-special li::before { content:''; flex-shrink:0; width:18px; height:13px; margin-top:3px; background:url('<?= base_url('assets/home/bullet-arrow.png') ?>') no-repeat center / contain; }

  .h-special h2 a { color:inherit; }
  .h-special h2 a:hover { text-decoration:underline; text-underline-offset:4px; }

  /* Event boxes under the World Days strip */
  .h-events { margin-top:14px; display:grid; grid-template-columns:repeat(auto-fit, minmax(280px, 1fr)); gap:14px; }
  .h-event { display:flex; flex-direction:column; align-items:flex-start; gap:10px; padding:18px 22px; background:#001137; color:#fff; border-left:6px solid var(--gold); font:400 15px/1.5 'Roboto', Arial, sans-serif; }
  .h-event-text { color:#d5dbf3; }
  .h-event .h-days-more { margin-left:0; margin-top:auto; color:#ffd84d; }
  .h-event:hover .h-days-more { text-decoration:underline; }

  /* Breaking news ticker under the main banner */
  .h-breaking { display:flex; align-items:stretch; background:#fff; border-top:3px solid #c81212; border-bottom:1px solid #ddd; font-family:'Roboto', Arial, sans-serif; overflow:hidden; }
  .h-breaking-label { flex-shrink:0; display:flex; align-items:center; padding:0 22px; background:#c81212; color:#fff; font-weight:700; font-size:17px; text-transform:uppercase; letter-spacing:.3px; white-space:nowrap; }
  .h-breaking-track { flex:1; min-width:0; overflow:hidden; }
  .h-breaking-list { display:flex; width:max-content; animation:h-ticker 90s linear infinite; }
  .h-breaking:hover .h-breaking-list, .h-breaking:focus-within .h-breaking-list { animation-play-state:paused; }
  .h-breaking-list a { display:block; padding:14px 26px; font-size:16px; font-weight:500; color:#111; white-space:nowrap; border-right:1px solid #ddd; }
  .h-breaking-list a:hover { color:#c81212; text-decoration:underline; }
  @keyframes h-ticker { to { transform:translateX(-50%); } }
  @media (prefers-reduced-motion: reduce) {
    .h-breaking-list { animation:none; }
    .h-breaking-track { overflow-x:auto; }
  }
  @media (max-width:700px) {
    .h-breaking-label { padding:0 12px; font-size:13px; }
    .h-breaking-list a { padding:12px 18px; font-size:15px; }
  }

  /* World days strip */
  .h-days { margin-top:28px; display:flex; flex-wrap:wrap; align-items:center; gap:10px 26px; padding:16px 22px; background:#001137; color:#fff; border-left:6px solid var(--gold); font:400 15px/1.4 'Roboto', Arial, sans-serif; }
  .h-days:hover .h-days-more { text-decoration:underline; }
  .h-days-label { font:700 18px/1 'Playfair Display', Georgia, serif; color:var(--gold); }
  .h-day b { color:#ffd84d; font-weight:700; margin-right:4px; }
  .h-day.is-today b { background:var(--gold); color:#001137; padding:2px 8px; border-radius:4px; }
  .h-days-more { margin-left:auto; font-weight:700; text-transform:uppercase; font-size:13px; letter-spacing:.4px; }

  /* Business directory pair */
  .h-double { margin-top:46px; display:grid; grid-template-columns:461fr 847fr; align-items:stretch; }
  .h-double .h-banner, .h-double a { display:block; height:100%; }
  .h-double img { width:100%; height:100%; object-fit:cover; }

  /* Latest news from the feeds */
  .h-section-head { margin-top:80px; padding-bottom:14px; margin-bottom:26px; border-bottom:2px solid #001137; display:flex; justify-content:space-between; align-items:baseline; gap:20px; }
  .h-section-head h2 { font:400 26px/1.2 'Roboto', Arial, sans-serif; color:#001137; }
  .h-section-head a { font:400 16.7px/1 'Source Sans 3', Arial, sans-serif; text-transform:uppercase; color:#ac0204; }
  .h-section-head a:hover { text-decoration:underline; }
  .h-row + .h-row { margin-top:46px; }

  @media (max-width:1100px) {
    .h-row { column-gap:40px; }
    .h-card + .h-card::before { left:-20px; }
    .h-special { grid-template-columns:minmax(0,1fr) minmax(0,1fr); }
    .h-special h2 { font-size:25px; line-height:31px; margin-right:16px; }
    .h-special li { padding-right:20px; }
  }
  @media (max-width:800px) {
    .h-wrap { padding:0 16px; }
    .h-row { grid-template-columns:minmax(0,1fr); row-gap:34px; }
    .h-card { grid-row:auto; grid-template-rows:none; }
    .h-card + .h-card { padding-top:34px; border-top:1px solid #d7d7d7; }
    .h-card + .h-card::before { display:none; }
    .h-card h3 { font-size:19px; line-height:27px; margin-top:16px; }
    .h-card p { margin-top:10px; text-align:left; }
    .h-more { margin-top:10px; }
    .h-box { margin:20px -6px 0; padding:20px 6px 10px; }
    .h-plain, .h-section-head { margin-top:50px; }
    .h-banner.is-framed, .h-banner.is-strip, .h-banner.is-awards, .h-double { margin-top:34px; }
    .h-special { margin:40px 0 0; padding:0 0 26px; grid-template-columns:minmax(0,1fr); }
    .h-special > img { margin:0; }
    .h-special-label { margin:22px 16px 0; }
    .h-special h2 { margin:14px 16px 0; font-size:23px; line-height:29px; }
    .h-special ul { margin-top:18px; }
    .h-special li { padding:12px 16px; gap:12px; }
    .h-double { grid-template-columns:minmax(0,1fr); }
    .h-hero-text { right:5%; bottom:8%; }
    .float-call-widget { display:none; }
    .promo-strip { padding:10px 16px; flex-wrap:wrap; }
  }
</style>
<?= view('front/_site_css') ?>
</head>
<body>

  <?= view('front/_header', ['nav' => $nav]) ?>

  <?php if (!empty($promo['is_active'])): ?>
  <div class="promo-strip">
    <span class="promo-icon"><?= esc($promo['icon'] ?? '📢') ?></span>
    <span class="promo-text"><?= esc($promo['text'] ?? '') ?></span>
    <?php if (!empty($promo['button_text'])): ?>
      <a class="promo-btn" href="<?= esc(page_url($promo['button_link']), 'attr') ?>"><?= esc($promo['button_text']) ?></a>
    <?php endif; ?>
    <button class="promo-close" type="button" aria-label="Close">✕</button>
  </div>
  <?php endif; ?>

  <?php if (!empty($heroSlides)): ?>
  <section class="h-hero" id="heroCarousel" aria-label="Featured">
    <?php foreach ($heroSlides as $i => $hero): ?>
      <?php $link = page_url($hero['cta_link'] ?? null); $text = $hero['tag'] ?: ($hero['headline'] ?? ''); ?>
      <?php if (!empty($hero['background_image'])): ?>
      <div class="h-slide<?= $i === 0 ? ' active' : '' ?>">
        <?php if ($link !== '#'): ?><a href="<?= esc($link) ?>"><?php endif; ?>
        <img src="<?= esc($img($hero['background_image'])) ?>" alt="">
        <?php if ($text): ?><div class="h-hero-text"><?= esc($text) ?></div><?php endif; ?>
        <?php if ($link !== '#'): ?></a><?php endif; ?>
      </div>
      <?php else: ?>
      <div class="h-slide is-text<?= $i === 0 ? ' active' : '' ?>">
        <div class="h-hero-text"><?= esc($text) ?></div>
        <?php if (!empty($hero['tag']) && !empty($hero['headline'])): ?><p><?= esc($hero['headline']) ?></p><?php endif; ?>
      </div>
      <?php endif; ?>
    <?php endforeach; ?>
    <?php if (count($heroSlides) > 1): ?>
    <div class="h-dots">
      <?php foreach ($heroSlides as $i => $hero): ?>
        <button type="button" data-slide="<?= $i ?>" aria-label="Show slide <?= $i + 1 ?>"<?= $i === 0 ? ' aria-current="true"' : '' ?>></button>
      <?php endforeach; ?>
    </div>
    <?php endif; ?>
  </section>
  <?php endif; ?>

  <?php $breaking = (new \App\Models\NewsFeedModel())->orderBy('pub_date', 'DESC')->orderBy('id', 'DESC')->findAll(12); ?>
  <?php if ($breaking): ?>
  <div class="h-breaking" aria-label="Breaking news">
    <span class="h-breaking-label">Breaking News</span>
    <div class="h-breaking-track">
      <div class="h-breaking-list">
        <?php for ($copy = 0; $copy < 2; $copy++): /* twice, so the scroll loops without a gap */ ?>
          <?php foreach ($breaking as $b): ?><a href="<?= esc(page_url(\App\Models\NewsFeedModel::articlePath($b))) ?>"<?= $copy ? ' aria-hidden="true" tabindex="-1"' : '' ?>><?= esc($b['title']) ?></a><?php endforeach; ?>
        <?php endfor; ?>
      </div>
    </div>
  </div>
  <?php endif; ?>

  <main class="h-wrap">

    <?php if ($grid1): ?>
    <div class="h-box"><div class="h-row">
      <?php foreach ($grid1 as $a): ?><?= $card($a['title'], $a['image'], $a['description'], page_url($a['link_url']), $a['link_text']) ?><?php endforeach; ?>
    </div></div>
    <?php endif; ?>

    <?php $W = \App\Libraries\WorldDays::class; $todays = $W::onToday(); $soon = $W::upcoming($todays ? 2 : 3); ?>
    <?php if ($todays || $soon): ?>
    <a class="h-days" href="<?= base_url('world-days') ?>">
      <span class="h-days-label">World Days</span>
      <?php foreach ($todays as $d): ?><span class="h-day is-today"><b>Today</b> <?= esc($d['name']) ?></span><?php endforeach; ?>
      <?php foreach ($soon as $d): ?><span class="h-day"><b><?= esc($W::label($d)) ?></b> <?= esc($d['name']) ?></span><?php endforeach; ?>
      <span class="h-days-more">Full calendar</span>
    </a>
    <?php endif; ?>

    <?php $eventBoxes = db_connect()->tableExists('event_boxes') ? db_connect()->table('event_boxes')->where('is_active', 1)->orderBy('sort_order')->orderBy('id')->get()->getResultArray() : []; ?>
    <?php if ($eventBoxes): ?>
    <div class="h-events">
      <?php foreach ($eventBoxes as $box): ?>
        <?php $boxLink = trim((string) $box['link']); $external = preg_match('~^https?://~i', $boxLink); ?>
        <a class="h-event" href="<?= esc($boxLink !== '' ? page_url($boxLink) : '#') ?>"<?= $external ? ' target="_blank" rel="noopener"' : '' ?>>
          <span class="h-days-label"><?= esc($box['title']) ?></span>
          <?php if ($box['text'] !== ''): ?><span class="h-event-text"><?= esc($box['text']) ?></span><?php endif; ?>
          <?php if ($box['button_text'] !== ''): ?><span class="h-days-more"><?= esc($box['button_text']) ?></span><?php endif; ?>
        </a>
      <?php endforeach; ?>
    </div>
    <?php endif; ?>

    <?= $banner($wtmBanner, 'is-framed') ?>

    <?php if ($grid2): ?>
    <div class="h-row h-plain">
      <?php foreach ($grid2 as $a): ?><?= $card($a['title'], $a['image'], $a['description'], page_url($a['link_url']), $a['link_text']) ?><?php endforeach; ?>
    </div>
    <?php endif; ?>

    <?= $banner($retailBanner, 'is-strip') ?>

    <section class="h-special">
      <img src="<?= base_url('assets/home/special-report-coins.jpg') ?>" alt="Pound coins on a banknote">
      <div>
        <div class="h-special-label">Special reports: October 7<sup>th</sup> 2023</div>
        <h2><a href="<?= base_url('news/business') ?>">GBP exchange rates climb despite warnings regarding the UK economy</a></h2>
        <ul>
          <li>The Pound began the week in a volatile fashion, trading in over a 1-cent range against the Euro after testing the 1.1650 handle once again.</li>
          <li>Sterling has also climbed recently against the US Dollar, driven by a combination of Sterling strength and US Dollar weakness.</li>
          <li>Markets remain cautious as analysts flag broader risks to the UK economic outlook heading into Q4.</li>
          <li>Traders are watching central bank commentary closely for signals on the next rate decision.</li>
        </ul>
      </div>
    </section>

    <?php if ($dirLeftBanner || $dirRightBanner): ?>
    <div class="h-double">
      <?= $banner($dirLeftBanner, '') ?>
      <?= $banner($dirRightBanner, '') ?>
    </div>
    <?php endif; ?>

    <?php if ($feeds): ?>
    <div class="h-section-head">
      <h2>Latest news</h2>
      <a href="<?= base_url('news') ?>">All news</a>
    </div>
    <div data-live="home-feeds">
      <?php foreach (array_chunk(array_slice($feeds, 0, 6), 3) as $row): ?>
      <div class="h-row">
        <?php foreach ($row as $f): ?><?= $card($f['title'], $f['image_url'], $f['description'], base_url(\App\Models\NewsFeedModel::articlePath($f))) ?><?php endforeach; ?>
      </div>
      <?php endforeach; ?>
    </div>
    <?php endif; ?>

    <?= $banner($awardsBanner, 'is-awards') ?>

  </main>

  <?= view('front/_footer', [
      'footer'       => $footer,
      'footerBrand'  => $footerBrand,
      'footerSocial' => $footerSocial,
      'footerLegal'  => $footerLegal,
  ]) ?>

  <script>
    document.querySelectorAll('.promo-close').forEach(function (b) {
      b.addEventListener('click', function () { b.parentElement.style.display = 'none'; });
    });

    // Hero: changes every 6 seconds, or when a dot is pressed
    (function () {
      var slides = document.querySelectorAll('.h-slide'), dots = document.querySelectorAll('.h-dots button');
      if (slides.length < 2) return;
      var current = 0, timer;
      function goTo(i) {
        slides[current].classList.remove('active'); dots[current].removeAttribute('aria-current');
        current = (i + slides.length) % slides.length;
        slides[current].classList.add('active'); dots[current].setAttribute('aria-current', 'true');
      }
      function start() {
        if (!window.matchMedia('(prefers-reduced-motion: reduce)').matches) timer = setInterval(function () { goTo(current + 1); }, 6000);
      }
      dots.forEach(function (dot) {
        dot.addEventListener('click', function () { clearInterval(timer); goTo(Number(dot.dataset.slide)); start(); });
      });
      start();
    })();
  </script>
</body>
</html>
