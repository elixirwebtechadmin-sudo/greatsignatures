<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Business Times UK</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600;700;800&family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
<style>
  :root {
    --navy:#0b1440;
    --navy-light:#152363;
    --navy-mid:#1a2d70;
    --red:#e8232a;
    --red-dark:#c81212;
    --gold:#f5c400;
    --gray-text:#5a6072;
    --bg-soft:#f5f6fa;
    --promo-bg:#fdeaec;
  }
  * { box-sizing:border-box; margin:0; padding:0; }
  html { scroll-behavior:smooth; }
  body { font-family:'Inter', Arial, sans-serif; color:#22263a; background:#fff; }
  a { text-decoration:none; color:inherit; }
  img { max-width:100%; display:block; }
  h1,h2,h3 { font-family:'Playfair Display', serif; }
  button { font-family:inherit; cursor:pointer; }

  /* ============ NAVBAR (Tata AIA style) ============ */
  .navbar { display:flex; align-items:center; justify-content:space-between; padding:14px 32px; background:#fff; box-shadow:0 1px 3px rgba(0,0,0,.06); position:relative; z-index:50; }
  .nav-left { display:flex; align-items:center; gap:14px; }
  .logo-badge { width:36px; height:36px; border-radius:50%; background:linear-gradient(135deg,var(--navy),var(--navy-light)); display:flex; align-items:center; justify-content:center; color:var(--gold); font-weight:800; font-size:16px; flex-shrink:0; }
  .logo-text { font-weight:800; font-size:19px; color:var(--navy); letter-spacing:.2px; white-space:nowrap; }
  .logo-text span { color:var(--red-dark); }

  .nav-menu { display:flex; align-items:center; gap:30px; margin-left:26px; }
  .nav-item { position:relative; }
  .nav-item > a { display:flex; align-items:center; gap:5px; font-size:14.5px; font-weight:600; color:#2b2f45; padding:8px 0; }
  .nav-item > a::after { content:'▾'; font-size:10px; color:#888; transition:transform .2s; }
  .nav-item:hover > a { color:var(--red-dark); }
  .nav-item:hover > a::after { transform:rotate(180deg); color:var(--red-dark); }

  /* Dropdown panel */
  .dropdown-panel { position:absolute; top:100%; left:0; margin-top:14px; background:#fff; border-radius:14px; box-shadow:0 16px 40px rgba(20,25,60,.16); padding:14px; width:290px; opacity:0; visibility:hidden; transform:translateY(8px); transition:opacity .2s ease, transform .2s ease, visibility .2s; z-index:80; }
  .nav-item:hover .dropdown-panel { opacity:1; visibility:visible; transform:translateY(0); }
  .dropdown-panel::before { content:''; position:absolute; top:-7px; left:28px; width:14px; height:14px; background:#fff; transform:rotate(45deg); }
  .dd-item { display:flex; align-items:center; gap:14px; padding:11px 10px; border-radius:9px; transition:background .15s; }
  .dd-item:hover { background:var(--bg-soft); }
  .dd-icon { width:36px; height:36px; border-radius:50%; background:var(--promo-bg); display:flex; align-items:center; justify-content:center; font-size:16px; flex-shrink:0; }
  .dd-label { font-size:13.5px; font-weight:600; color:#2b2f45; display:flex; align-items:center; gap:8px; flex-wrap:wrap; }
  .dd-badge { background:var(--promo-bg); color:var(--red-dark); font-size:9.5px; font-weight:800; padding:3px 8px; border-radius:10px; border:1px solid #f3c3c6; letter-spacing:.3px; }

  .nav-right { display:flex; align-items:center; gap:18px; }
  .btn-solid { background:var(--red-dark); color:#fff; border:none; padding:11px 22px; border-radius:24px; font-weight:700; font-size:14px; transition:background .2s; }
  .btn-solid:hover { background:var(--red); }
  .btn-outline { background:#fff; color:var(--red-dark); border:1.5px solid var(--red-dark); padding:10px 20px; border-radius:24px; font-weight:700; font-size:14px; transition:.2s; }
  .btn-outline:hover { background:var(--promo-bg); }
  .icon-btn { width:22px; height:22px; display:flex; align-items:center; justify-content:center; color:var(--navy); font-size:17px; background:none; border:none; }
  .nav-icons { display:flex; align-items:center; gap:16px; }
  .hamburger-icon { display:flex; flex-direction:column; gap:4px; background:none; border:none; cursor:pointer; }
  .hamburger-icon span { width:22px; height:2.5px; background:var(--navy); border-radius:2px; }

  .mobile-nav-toggle { display:none; }

  /* ============ Promo strip ============ */
  .promo-strip { display:flex; align-items:center; gap:14px; background:var(--promo-bg); padding:13px 32px; }
  .promo-icon { font-size:16px; flex-shrink:0; }
  .promo-text { flex:1; font-size:14px; color:#5a2027; font-weight:500; }
  .promo-btn { background:var(--navy); color:#fff; border:none; padding:9px 18px; border-radius:20px; font-size:12.5px; font-weight:700; letter-spacing:.4px; white-space:nowrap; flex-shrink:0; }
  .promo-close { background:none; border:none; font-size:16px; color:#8a5a60; flex-shrink:0; }

  /* ============ HERO (Tata AIA style banner) ============ */
  .hero-banner { position:relative; margin:18px 32px; border-radius:20px; overflow:hidden; min-height:460px; }
  .hero-slide { position:absolute; inset:0; display:flex; align-items:center; opacity:0; visibility:hidden; transition:opacity .6s ease; background:linear-gradient(120deg, var(--navy) 0%, var(--navy-mid) 55%, #3a2a72 100%); }
  .hero-slide.active { position:relative; opacity:1; visibility:visible; }
  .hero-inner { display:flex; align-items:center; justify-content:space-between; width:100%; padding:50px 56px; gap:30px; }
  .hero-left { max-width:520px; color:#fff; flex-shrink:0; }
  .hero-tag { font-size:19px; font-style:italic; font-weight:600; margin-bottom:10px; color:#e8ecff; font-family:'Playfair Display',serif; }
  .hero-headline { font-size:38px; font-weight:800; line-height:1.25; margin-bottom:26px; font-family:'Inter',sans-serif; }
  .hero-headline sup { font-size:16px; }
  .hero-stats { display:flex; border:1px solid rgba(255,255,255,.35); border-radius:12px; overflow:hidden; margin-bottom:26px; }
  .hero-stats > div { flex:1; padding:16px 18px; font-size:14.5px; font-weight:700; }
  .hero-stats > div:first-child { border-right:1px solid rgba(255,255,255,.35); }
  .hero-cta-row { display:flex; align-items:center; gap:22px; margin-bottom:22px; flex-wrap:wrap; }
  .hero-know-btn { background:#fff; color:var(--red-dark); border:none; padding:14px 28px; border-radius:8px; font-weight:800; font-size:15px; }
  .hero-hashtag { font-style:italic; font-size:15px; color:#e8ecff; font-weight:600; }
  .hero-footnote { font-size:11px; color:#b9c0e8; line-height:1.6; max-width:600px; }

  .hero-right { position:relative; flex-shrink:0; display:flex; align-items:center; justify-content:center; }
  .hero-right img { width:340px; height:340px; object-fit:cover; border-radius:16px; }
  .hero-badge-card { position:absolute; top:-14px; right:-24px; background:#fff; border-radius:10px; padding:14px 18px; box-shadow:0 10px 26px rgba(0,0,0,.25); width:200px; }
  .hero-badge-card .b-eyebrow { font-size:9px; color:#999; text-transform:uppercase; letter-spacing:.5px; margin-bottom:4px; }
  .hero-badge-card .b-name { font-size:13px; font-weight:800; color:var(--navy); }
  .hero-badge-card .b-name2 { font-size:13px; font-weight:800; color:var(--red-dark); margin-bottom:2px; }

  .hero-dots { position:absolute; bottom:20px; left:56px; display:flex; gap:6px; z-index:10; }
  .hero-dots span { width:22px; height:5px; border-radius:3px; background:rgba(255,255,255,.35); cursor:pointer; transition:background .2s; }
  .hero-dots span.active { background:#fff; }

  .float-call-widget { position:fixed; right:24px; top:50%; transform:translateY(-50%); background:#fff; border-radius:14px; box-shadow:0 8px 24px rgba(0,0,0,.18); padding:16px 18px; display:flex; align-items:center; gap:12px; z-index:60; max-width:230px; }
  .float-call-widget .call-icon { width:38px; height:38px; border-radius:50%; background:var(--promo-bg); display:flex; align-items:center; justify-content:center; font-size:17px; flex-shrink:0; }
  .float-call-widget .call-text { font-size:12px; color:#444; line-height:1.4; }
  .float-call-widget .call-text b { color:var(--navy); font-size:14px; display:block; }
  .float-call-widget .call-close { position:absolute; top:6px; right:8px; font-size:12px; color:#999; background:none; border:none; }

  /* ============ Sections below hero (existing content) ============ */
  .section-pad { padding:44px 20px; max-width:1240px; margin:0 auto; }
  .section-title { font-size:24px; color:var(--navy); border-left:5px solid var(--red); padding-left:14px; margin-bottom:26px; font-weight:800; }

  .grid3 { display:grid; grid-template-columns:repeat(3,1fr); gap:26px; }
  .card { background:#fff; border-radius:10px; overflow:hidden; box-shadow:0 2px 14px rgba(20,25,60,.06); border:1px solid #f0f0f3; transition:transform .25s ease, box-shadow .25s ease; }
  .card:hover { transform:translateY(-6px); box-shadow:0 14px 30px rgba(20,25,60,.13); }
  .card .img-wrap { overflow:hidden; height:190px; }
  .card img { width:100%; height:100%; object-fit:cover; transition:transform .4s ease; }
  .card:hover img { transform:scale(1.07); }
  .card-body { padding:18px 20px 22px; }
  .card h3 { font-size:18px; line-height:1.35; margin-bottom:10px; color:var(--navy); }
  .card p { font-size:13.5px; color:var(--gray-text); line-height:1.6; margin-bottom:14px; }
  .read-more { color:var(--red-dark); font-size:12px; font-weight:800; letter-spacing:.6px; display:inline-flex; align-items:center; gap:6px; }
  .read-more::after { content:'→'; transition:transform .2s; }
  .read-more:hover::after { transform:translateX(4px); }

  .banner-full { max-width:1240px; margin:10px auto; padding:0 20px; }
  .banner-full img { width:100%; border-radius:10px; }

  .special { display:grid; grid-template-columns:38% 62%; gap:30px; align-items:stretch; }
  .special .img-box { border-radius:10px; overflow:hidden; }
  .special img { width:100%; height:100%; min-height:300px; object-fit:cover; }
  .special .tag { color:#999; font-size:12px; margin-bottom:8px; font-weight:600; letter-spacing:.4px; }
  .special h2 { color:var(--navy); font-size:24px; margin-bottom:18px; line-height:1.35; }
  .special ul { list-style:none; }
  .special li { display:flex; gap:12px; padding:13px 0; border-top:1px solid #eee; font-size:13.5px; color:#4a4f63; line-height:1.55; }
  .special li:first-child { border-top:none; }
  .special li:before { content:"→"; color:var(--red-dark); font-weight:800; flex-shrink:0; }

  .double-banner { display:grid; grid-template-columns:1fr 1fr; gap:20px; max-width:1240px; margin:10px auto; padding:0 20px; }
  .double-banner img { width:100%; height:150px; object-fit:cover; border-radius:10px; }

  /* ============ FOOTER — matches navbar/dropdown/promo-strip design ============ */
  footer { background:#fff; border-top:1px solid #f0f0f3; margin-top:30px; }
  .footer-brand-row { display:flex; align-items:center; justify-content:space-between; padding:28px 32px; max-width:1240px; margin:0 auto; flex-wrap:wrap; gap:20px; }
  .footer-brand-left { display:flex; align-items:center; gap:14px; }
  .footer-brand-left .logo-text { font-size:20px; }
  .footer-tagline { font-size:12.5px; color:#999; margin-top:2px; }
  .footer-social-row { display:flex; align-items:center; gap:10px; }
  .footer-social-row .icon-btn { width:38px; height:38px; border-radius:50%; background:var(--bg-soft); font-size:15px; color:var(--navy); transition:.2s; }
  .footer-social-row .icon-btn:hover { background:var(--promo-bg); color:var(--red-dark); transform:translateY(-2px); }
  .footer-divider-strip { background:var(--promo-bg); padding:13px 32px; text-align:center; font-size:13px; color:#5a2027; font-weight:600; }
  .footer-links-wrap { max-width:1240px; margin:0 auto; padding:38px 32px 10px; }
  .footer-groups { display:grid; grid-template-columns:repeat(5, 1fr); gap:24px; }
  .footer-group-card { background:var(--bg-soft); border-radius:14px; padding:18px; }
  .footer-group-title { font-size:12px; font-weight:800; text-transform:uppercase; letter-spacing:.6px; color:var(--navy); margin-bottom:10px; padding-bottom:10px; border-bottom:1px solid #e6e7ef; }
  .footer-dd-item { display:flex; align-items:center; gap:12px; padding:8px 6px; border-radius:9px; font-size:13px; font-weight:600; color:#2b2f45; transition:background .15s; }
  .footer-dd-item:hover { background:#fff; color:var(--red-dark); }
  .footer-dd-icon { width:28px; height:28px; border-radius:50%; background:#fff; display:flex; align-items:center; justify-content:center; font-size:13px; flex-shrink:0; }
  .footer-bottom-bar { display:flex; align-items:center; justify-content:space-between; flex-wrap:wrap; gap:14px; max-width:1240px; margin:20px auto 0; padding:20px 32px; border-top:1px solid #f0f0f3; }
  .footer-copyright { font-size:12.5px; color:#888; }
  .footer-copyright b { color:var(--navy); }
  .footer-legal-links { display:flex; gap:18px; font-size:12.5px; color:#888; }
  .footer-legal-links a:hover { color:var(--red-dark); }

  /* ================= RESPONSIVE ================= */
  @media (max-width: 1100px) {
    .nav-menu { display:none; }
    .mobile-nav-toggle { display:flex; }
    .hero-right img { width:260px; height:260px; }
    .hero-badge-card { width:170px; padding:10px 14px; right:-10px; }
    .footer-groups { grid-template-columns:repeat(3,1fr); }
  }

  @media (max-width: 1100px) {
    .nav-menu.mobile-open { display:flex; flex-direction:column; align-items:flex-start; position:absolute; top:64px; left:0; right:0; background:#fff; padding:16px 24px; box-shadow:0 8px 20px rgba(0,0,0,.1); gap:6px; margin-left:0; z-index:90; max-height:75vh; overflow-y:auto; }
    .nav-menu.mobile-open .nav-item { width:100%; }
    .nav-menu.mobile-open .dropdown-panel { position:static; opacity:1; visibility:visible; transform:none; box-shadow:none; width:100%; margin-top:4px; display:none; }
    .nav-menu.mobile-open .dropdown-panel::before { display:none; }
    .nav-menu.mobile-open .nav-item.open .dropdown-panel { display:block; }
  }

  @media (max-width: 960px) {
    .grid3 { grid-template-columns:repeat(2,1fr); }
    .special { grid-template-columns:1fr; }
    .special .img-box img { min-height:220px; }
    .hero-inner { flex-direction:column; text-align:center; padding:36px 26px; }
    .hero-left { max-width:100%; }
    .hero-stats { justify-content:center; }
    .hero-cta-row { justify-content:center; }
    .hero-dots { left:50%; transform:translateX(-50%); }
    .float-call-widget { display:none; }
    .footer-groups { grid-template-columns:repeat(2,1fr); }
    .footer-brand-row { justify-content:center; text-align:center; }
  }

  @media (max-width: 700px) {
    .navbar { padding:12px 16px; }
    .logo-text { font-size:15px; }
    .nav-right .btn-outline { display:none; }
    .promo-strip { padding:10px 16px; flex-wrap:wrap; }
    .promo-text { font-size:12.5px; }
    .hero-banner { margin:12px 12px; border-radius:14px; min-height:auto; }
    .hero-headline { font-size:24px; }
    .hero-tag { font-size:15px; }
    .hero-stats { flex-direction:column; }
    .hero-stats > div:first-child { border-right:none; border-bottom:1px solid rgba(255,255,255,.35); }
    .grid3 { grid-template-columns:1fr; }
    .double-banner { grid-template-columns:1fr; }
    .section-pad { padding:30px 16px; }
    .hero-right img { width:190px; height:190px; }
    .hero-badge-card { position:static; margin-top:16px; width:100%; }
    .footer-groups { grid-template-columns:1fr 1fr; }
    .footer-links-wrap { padding:28px 16px 6px; }
    .footer-brand-row { padding:22px 16px; }
    .footer-divider-strip { padding:11px 16px; font-size:12px; }
    .footer-bottom-bar { flex-direction:column; text-align:center; padding:18px 16px; }
    .footer-legal-links { justify-content:center; flex-wrap:wrap; }
  }

  @media (max-width: 460px) {
    .footer-groups { grid-template-columns:1fr; }
  }
</style>
</head>
<body>

  <?php
    // Dynamic data comes from Home::index() — see app/Controllers/Home.php
    $wtmBanner        = $banners['wtm_event'] ?? null;
    $retailBanner     = $banners['retail_expo'] ?? null;
    $dirLeftBanner    = $banners['directory_left'] ?? null;
    $dirRightBanner   = $banners['directory_right'] ?? null;
    $awardsBanner     = $banners['awards_2023'] ?? null;
    $imgOrPlaceholder = function ($path) {
        if (!$path) return 'https://placehold.co/600x150?text=Add+banner+in+Admin';
        return strpos($path, 'http') === 0 ? $path : base_url($path);
    };
  ?>

  <!-- ============ NAVBAR ============ -->
  <div class="navbar">
    <div class="nav-left">
      <a href="<?= base_url() ?>" style="display:flex; align-items:center; gap:14px;">
        <div class="logo-badge">GS</div>
        <div class="logo-text">Great  <span>Signatures</span> </div>
      </a>
      <?= view('front/_nav', ['nav' => $nav]) ?>
    </div>
    <div class="nav-right">
      <div class="nav-icons">
        <button class="hamburger-icon" id="menuToggle"><span></span><span></span><span></span></button>
      </div>
    </div>
  </div>

  <?php if (!empty($promo['is_active'])): ?>
  <!-- ============ PROMO STRIP ============ -->
  <div class="promo-strip">
    <span class="promo-icon"><?= esc($promo['icon'] ?? '📢') ?></span>
    <span class="promo-text"><?= esc($promo['text'] ?? '') ?></span>
    <?php if (!empty($promo['button_text'])): ?>
      <button class="promo-btn" onclick="window.location='<?= esc(page_url($promo['button_link']), 'attr') ?>'"><?= esc($promo['button_text']) ?></button>
    <?php endif; ?>
    <button class="promo-close">✕</button>
  </div>
  <?php endif; ?>

  <?php if (!empty($heroSlides)): ?>
  <!-- ============ HERO BANNER CAROUSEL ============ -->
  <div class="hero-banner" id="heroCarousel">
    <?php foreach ($heroSlides as $i => $hero): ?>
      <?php
        $bgUrl = !empty($hero['background_image']) ? $imgOrPlaceholder($hero['background_image']) : null;
        $slideStyle = $bgUrl ? "background-image:linear-gradient(120deg, rgba(11,20,64,.88) 0%, rgba(26,45,112,.82) 55%, rgba(58,42,114,.78) 100%), url('" . esc($bgUrl, 'attr') . "'); background-size:cover; background-position:center;" : '';
      ?>
      <div class="hero-slide <?= $i === 0 ? 'active' : '' ?>" style="<?= $slideStyle ?>">
        <div class="hero-inner">
          <div class="hero-left">
            <?php if (!empty($hero['tag'])): ?><div class="hero-tag"><?= esc($hero['tag']) ?></div><?php endif; ?>
            <h1 class="hero-headline"><?= esc($hero['headline'] ?? '') ?></h1>
            <?php if (!empty($hero['stat1']) || !empty($hero['stat2'])): ?>
            <div class="hero-stats">
              <?php if (!empty($hero['stat1'])): ?><div><?= esc($hero['stat1']) ?></div><?php endif; ?>
              <?php if (!empty($hero['stat2'])): ?><div><?= esc($hero['stat2']) ?></div><?php endif; ?>
            </div>
            <?php endif; ?>
            <div class="hero-cta-row">
              <?php if (!empty($hero['cta_text'])): ?>
                <button class="hero-know-btn" onclick="window.location='<?= esc(page_url($hero['cta_link']), 'attr') ?>'"><?= esc($hero['cta_text']) ?></button>
              <?php endif; ?>
              <?php if (!empty($hero['hashtag'])): ?><span class="hero-hashtag"><?= esc($hero['hashtag']) ?></span><?php endif; ?>
            </div>
            <?php if (!empty($hero['footnote'])): ?><div class="hero-footnote"><?= esc($hero['footnote']) ?></div><?php endif; ?>
          </div>
          <?php if (!empty($hero['image']) || !empty($hero['badge_eyebrow'])): ?>
          <div class="hero-right">
            <?php if (!empty($hero['image'])): ?><img src="<?= esc($imgOrPlaceholder($hero['image'])) ?>" alt="hero visual"><?php endif; ?>
            <?php if (!empty($hero['badge_eyebrow']) || !empty($hero['badge_name'])): ?>
            <div class="hero-badge-card">
              <?php if (!empty($hero['badge_eyebrow'])): ?><div class="b-eyebrow"><?= esc($hero['badge_eyebrow']) ?></div><?php endif; ?>
              <?php if (!empty($hero['badge_name2'])): ?><div class="b-name2"><?= esc($hero['badge_name2']) ?></div><?php endif; ?>
              <?php if (!empty($hero['badge_name'])): ?><div class="b-name"><?= esc($hero['badge_name']) ?></div><?php endif; ?>
            </div>
            <?php endif; ?>
          </div>
          <?php endif; ?>
        </div>
      </div>
    <?php endforeach; ?>

    <?php if (count($heroSlides) > 1): ?>
    <div class="hero-dots">
      <?php foreach ($heroSlides as $i => $hero): ?>
        <span class="<?= $i === 0 ? 'active' : '' ?>" data-slide="<?= $i ?>"></span>
      <?php endforeach; ?>
    </div>
    <?php endif; ?>
  </div>
  <?php endif; ?>

  <?php if (!empty($call['is_active'])): ?>
  <div class="float-call-widget">
    <button class="call-close">✕</button>
    <div class="call-icon"><?= esc($call['icon'] ?? '📞') ?></div>
    <div class="call-text"><?= esc($call['title'] ?? '') ?><b><?= esc($call['phone'] ?? '') ?></b><?= esc($call['timing'] ?? '') ?></div>
  </div>
  <?php endif; ?>
  
      <!-- ============ ARTICLE GRID 1 ============ -->
  <div class="section-pad">
    <div class="grid3" data-live="home-feeds">
      <?php foreach ($feeds as $ab): ?>
      <div class="card">
        <div class="img-wrap"><img src="<?= esc($imgOrPlaceholder($ab['image_url'])) ?>" alt=""></div>
        <div class="card-body">
          <h3><?= esc($ab['title']) ?></h3>
          <p><?= esc($ab['description']) ?></p>
          <a class="read-more" target="_blank" href="<?= esc($ab['link'], 'attr') ?>">Read More</a>
        </div>
      </div>
      <?php endforeach; ?>
    </div>
  </div>

  <!-- ============ ARTICLE GRID 1 ============ -->
  <div class="section-pad">
    <div class="grid3">
      <?php foreach ($grid1 as $a): ?>
      <div class="card">
        <div class="img-wrap"><img src="<?= esc($imgOrPlaceholder($a['image'])) ?>" alt=""></div>
        <div class="card-body">
          <h3><?= esc($a['title']) ?></h3>
          <p><?= esc($a['description']) ?></p>
          <a class="read-more" href="<?= esc(page_url($a['link_url']), 'attr') ?>"><?= esc($a['link_text']) ?></a>
        </div>
      </div>
      <?php endforeach; ?>
    </div>
  </div>

  <?php if ($wtmBanner): ?>
  <div class="banner-full">
    <a href="<?= esc(page_url($wtmBanner['link_url']), 'attr') ?>"><img src="<?= esc($imgOrPlaceholder($wtmBanner['image'])) ?>" alt="<?= esc($wtmBanner['alt_text']) ?>"></a>
  </div>
  <?php endif; ?>

  <!-- ============ ARTICLE GRID 2 ============ -->
  <div class="section-pad">
    <div class="grid3">
      <?php foreach ($grid2 as $a): ?>
      <div class="card">
        <div class="img-wrap"><img src="<?= esc($imgOrPlaceholder($a['image'])) ?>" alt=""></div>
        <div class="card-body">
          <h3><?= esc($a['title']) ?></h3>
          <p><?= esc($a['description']) ?></p>
          <a class="read-more" href="<?= esc(page_url($a['link_url']), 'attr') ?>"><?= esc($a['link_text']) ?></a>
        </div>
      </div>
      <?php endforeach; ?>
    </div>
  </div>

  <?php if ($retailBanner): ?>
  <div class="banner-full">
    <a href="<?= esc(page_url($retailBanner['link_url']), 'attr') ?>"><img src="<?= esc($imgOrPlaceholder($retailBanner['image'])) ?>" alt="<?= esc($retailBanner['alt_text']) ?>"></a>
  </div>
  <?php endif; ?>

  <div class="section-pad">
    <div class="special">
      <div class="img-box"><img src="https://placehold.co/500x320/f5c400/333333?text=Pound+Coins" alt=""></div>
      <div>
        <div class="tag">SPECIAL REPORTS</div>
        <h2>GBP exchange rates climb despite warnings regarding the UK economy</h2>
        <ul>
          <li>The Pound began the week in a volatile fashion, trading in over a 1-cent range against the Euro after testing the 1.1650 handle once again.</li>
          <li>Sterling has also climbed recently against the US Dollar, driven by a combination of Sterling strength and US Dollar weakness.</li>
          <li>Markets remain cautious as analysts flag broader risks to the UK economic outlook heading into Q4.</li>
          <li>Traders are watching central bank commentary closely for signals on the next rate decision.</li>
        </ul>
      </div>
    </div>
  </div>

  <?php if ($dirLeftBanner || $dirRightBanner): ?>
  <div class="double-banner">
    <?php if ($dirLeftBanner): ?><a href="<?= esc(page_url($dirLeftBanner['link_url']), 'attr') ?>"><img src="<?= esc($imgOrPlaceholder($dirLeftBanner['image'])) ?>" alt="<?= esc($dirLeftBanner['alt_text']) ?>"></a><?php endif; ?>
    <?php if ($dirRightBanner): ?><a href="<?= esc(page_url($dirRightBanner['link_url']), 'attr') ?>"><img src="<?= esc($imgOrPlaceholder($dirRightBanner['image'])) ?>" alt="<?= esc($dirRightBanner['alt_text']) ?>"></a><?php endif; ?>
  </div>
  <?php endif; ?>

  <?php if ($awardsBanner): ?>
  <div class="banner-full">
    <a href="<?= esc(page_url($awardsBanner['link_url']), 'attr') ?>"><img src="<?= esc($imgOrPlaceholder($awardsBanner['image'])) ?>" alt="<?= esc($awardsBanner['alt_text']) ?>"></a>
  </div>
  <?php endif; ?>

  <?= view('front/_footer', [
      'footer'       => $footer,
      'footerBrand'  => $footerBrand,
      'footerSocial' => $footerSocial,
      'footerLegal'  => $footerLegal,
  ]) ?>

  <script>
    document.getElementById('menuToggle').addEventListener('click', function(){
      document.getElementById('navMenu').classList.toggle('mobile-open');
    });
    document.querySelectorAll('.nav-item > a').forEach(function(link){
      link.addEventListener('click', function(e){
        if (window.innerWidth <= 1100) {
          e.preventDefault();
          const item = link.parentElement;
          document.querySelectorAll('.nav-item').forEach(function(i){ if(i !== item) i.classList.remove('open'); });
          item.classList.toggle('open');
        }
      });
    });
    var promoClose = document.querySelector('.promo-close');
    if (promoClose) promoClose.addEventListener('click', function(){ document.querySelector('.promo-strip').style.display='none'; });
    var callClose = document.querySelector('.call-close');
    if (callClose) callClose.addEventListener('click', function(){ document.querySelector('.float-call-widget').style.display='none'; });

    // ---- Hero carousel: auto-rotate + click-to-navigate dots ----
    (function () {
      var slides = document.querySelectorAll('.hero-slide');
      var dots   = document.querySelectorAll('.hero-dots span');
      if (slides.length <= 1) return;

      var current = 0;
      var timer;

      function goTo(index) {
        slides[current].classList.remove('active');
        dots[current] && dots[current].classList.remove('active');
        current = (index + slides.length) % slides.length;
        slides[current].classList.add('active');
        dots[current] && dots[current].classList.add('active');
      }

      function nextSlide() { goTo(current + 1); }

      function startAutoplay() {
        timer = setInterval(nextSlide, 6000);
      }

      dots.forEach(function (dot) {
        dot.addEventListener('click', function () {
          clearInterval(timer);
          goTo(parseInt(dot.dataset.slide, 10));
          startAutoplay();
        });
      });

      startAutoplay();
    })();
  </script>

</body>
</html>
