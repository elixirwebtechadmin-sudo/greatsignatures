<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?= esc($entrepreneur['name']) ?> - Business Times UK</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600;700;800&family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
<style>
  :root {
    --navy:#0b1440;
    --navy-light:#152363;
    --red:#e8232a;
    --red-dark:#c81212;
    --gold:#f5c400;
    --gray-text:#5a6072;
    --bg-soft:#f0f2f8;
  }
  * { box-sizing:border-box; margin:0; padding:0; }
  html { scroll-behavior:smooth; }
  body { font-family:'Inter', Arial, sans-serif; color:#22263a; background:#fff; }
  a { text-decoration:none; color:inherit; }
  img { max-width:100%; display:block; }
  h1,h2,h3 { font-family:'Playfair Display', serif; }
  .wrap { max-width:1240px; margin:0 auto; padding:0 20px; }

  /* ===== Navbar (same as home) ===== */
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

  .dropdown-panel { position:absolute; top:100%; left:0; margin-top:14px; background:#fff; border-radius:14px; box-shadow:0 16px 40px rgba(20,25,60,.16); padding:14px; width:290px; opacity:0; visibility:hidden; transform:translateY(8px); transition:opacity .2s ease, transform .2s ease, visibility .2s; z-index:80; }
  .nav-item:hover .dropdown-panel { opacity:1; visibility:visible; transform:translateY(0); }
  .dropdown-panel::before { content:''; position:absolute; top:-7px; left:28px; width:14px; height:14px; background:#fff; transform:rotate(45deg); }
  .dd-item { display:flex; align-items:center; gap:14px; padding:11px 10px; border-radius:9px; transition:background .15s; }
  .dd-item:hover { background:var(--bg-soft); }
  .dd-icon { width:36px; height:36px; border-radius:50%; background:#fdeaec; display:flex; align-items:center; justify-content:center; font-size:16px; flex-shrink:0; }
  .dd-label { font-size:13.5px; font-weight:600; color:#2b2f45; display:flex; align-items:center; gap:8px; flex-wrap:wrap; }
  .dd-badge { background:#fdeaec; color:var(--red-dark); font-size:9.5px; font-weight:800; padding:3px 8px; border-radius:10px; border:1px solid #f3c3c6; letter-spacing:.3px; }

  .nav-right { display:flex; align-items:center; gap:18px; }
  .btn-solid { background:var(--red-dark); color:#fff; border:none; padding:11px 22px; border-radius:24px; font-weight:700; font-size:14px; transition:background .2s; cursor:pointer; font-family:inherit; }
  .btn-solid:hover { background:var(--red); }
  .btn-outline { background:#fff; color:var(--red-dark); border:1.5px solid var(--red-dark); padding:10px 20px; border-radius:24px; font-weight:700; font-size:14px; transition:.2s; cursor:pointer; font-family:inherit; }
  .btn-outline:hover { background:#fdeaec; }
  .icon-btn { width:22px; height:22px; display:flex; align-items:center; justify-content:center; color:var(--navy); font-size:17px; background:none; border:none; cursor:pointer; }
  .nav-icons { display:flex; align-items:center; gap:16px; }
  .hamburger-icon { display:flex; flex-direction:column; gap:4px; background:none; border:none; cursor:pointer; }
  .hamburger-icon span { width:22px; height:2.5px; background:var(--navy); border-radius:2px; }

  /* ===== Promo strip ===== */
  .promo-strip { display:flex; align-items:center; gap:14px; background:#fdeaec; padding:13px 32px; }
  .promo-icon { font-size:16px; flex-shrink:0; }
  .promo-text { flex:1; font-size:14px; color:#5a2027; font-weight:500; }
  .promo-btn { background:var(--navy); color:#fff; border:none; padding:9px 18px; border-radius:20px; font-size:12.5px; font-weight:700; letter-spacing:.4px; white-space:nowrap; flex-shrink:0; cursor:pointer; font-family:inherit; }
  .promo-close { background:none; border:none; font-size:16px; color:#8a5a60; flex-shrink:0; cursor:pointer; }

  .breadcrumb { font-size:13px; color:#777; padding:12px 24px; background:#fff; border-bottom:1px solid #eee; }
  .breadcrumb a { color:var(--red-dark); font-weight:700; }

  @media (max-width: 1100px) {
    .nav-menu { display:none; }
    .nav-menu.mobile-open { display:flex; flex-direction:column; align-items:flex-start; position:absolute; top:64px; left:0; right:0; background:#fff; padding:16px 24px; box-shadow:0 8px 20px rgba(0,0,0,.1); gap:6px; margin-left:0; z-index:90; max-height:75vh; overflow-y:auto; }
    .nav-menu.mobile-open .nav-item { width:100%; }
    .nav-menu.mobile-open .dropdown-panel { position:static; opacity:1; visibility:visible; transform:none; box-shadow:none; width:100%; margin-top:4px; display:none; }
    .nav-menu.mobile-open .dropdown-panel::before { display:none; }
    .nav-menu.mobile-open .nav-item.open .dropdown-panel { display:block; }
  }
  @media (max-width: 700px) {
    .navbar { padding:12px 16px; }
    .logo-text { font-size:15px; }
    .nav-right .btn-outline { display:none; }
    .promo-strip { padding:10px 16px; flex-wrap:wrap; }
    .promo-text { font-size:12.5px; }
  }

  /* ===== Profile Hero ===== */
  .profile-hero { background:linear-gradient(135deg, var(--navy) 0%, #060c30 100%); color:#fff; padding:60px 24px; position:relative; overflow:hidden; }
  .profile-hero::before { content:''; position:absolute; top:-80px; right:-80px; width:280px; height:280px; border-radius:50%; background:radial-gradient(circle, rgba(245,196,0,.18), transparent 70%); }
  .profile-hero-inner { max-width:1240px; margin:0 auto; display:flex; gap:44px; align-items:center; flex-wrap:wrap; position:relative; z-index:1; }
  .profile-pic-wrap { flex-shrink:0; }
  .profile-pic { width:200px; height:200px; border-radius:50%; object-fit:cover; border:6px solid var(--gold); box-shadow:0 10px 30px rgba(0,0,0,.35); }
  .profile-hero h1 { font-size:38px; margin-bottom:8px; font-weight:800; }
  .designation { color:var(--gold); font-size:18px; font-weight:700; margin-bottom:16px; }
  .motto { font-style:italic; font-size:16px; color:#cfd6f0; border-left:3px solid var(--red); padding-left:14px; margin-top:14px; max-width:620px; line-height:1.6; }
  .contact-chips { display:flex; gap:12px; margin-top:18px; flex-wrap:wrap; font-size:13px; }
  .contact-chips span { background:rgba(255,255,255,0.1); backdrop-filter:blur(4px); padding:7px 16px; border-radius:20px; border:1px solid rgba(255,255,255,.15); }

  /* ===== Sections ===== */
  .section { padding:46px 0; }
  .section-title { font-size:24px; color:var(--navy); border-left:5px solid var(--red); padding-left:14px; margin-bottom:26px; font-weight:800; }
  .card-box { background:#fff; border:1px solid #eee; border-radius:12px; padding:26px; box-shadow:0 3px 16px rgba(20,25,60,.05); transition:box-shadow .25s; }
  .card-box:hover { box-shadow:0 10px 28px rgba(20,25,60,.10); }

  .two-col { display:grid; grid-template-columns:1fr 1fr; gap:24px; }
  .field-row { display:flex; padding:11px 0; border-bottom:1px solid #f2f2f5; font-size:14px; }
  .field-row:last-child { border-bottom:none; }
  .field-label { width:150px; color:#999; font-weight:700; flex-shrink:0; }
  .field-value { color:#222; font-weight:500; }

  .desc-text { font-size:14.5px; line-height:1.85; color:#4a4f63; }
  .card-box h3 { font-size:17px; margin-bottom:12px; color:var(--navy); font-weight:700; }

  .badge-grid { display:grid; grid-template-columns:repeat(3,1fr); gap:20px; }
  .badge-card { background:#fff; border:1px solid #eee; border-radius:12px; padding:24px; text-align:center; transition:transform .25s, box-shadow .25s; box-shadow:0 3px 14px rgba(20,25,60,.04); }
  .badge-card:hover { transform:translateY(-6px); box-shadow:0 14px 30px rgba(20,25,60,.12); }
  .badge-icon { width:54px; height:54px; border-radius:50%; background:linear-gradient(135deg,var(--gold),#e8a900); color:var(--navy); display:flex; align-items:center; justify-content:center; margin:0 auto 14px; font-weight:800; font-size:20px; }
  .badge-card h4 { font-size:14.5px; margin-bottom:6px; color:var(--navy); }
  .badge-card p { font-size:12.5px; color:#888; }

  .gallery-grid { display:grid; grid-template-columns:repeat(4,1fr); gap:16px; }
  .gallery-grid .g-item { overflow:hidden; border-radius:10px; height:160px; }
  .gallery-grid img { width:100%; height:100%; object-fit:cover; transition:transform .4s; }
  .gallery-grid .g-item:hover img { transform:scale(1.1); }

  .people-grid { display:grid; grid-template-columns:repeat(4,1fr); gap:20px; }
  .people-card { text-align:center; background:#fff; border:1px solid #eee; border-radius:12px; padding:20px 12px; transition:transform .25s; }
  .people-card:hover { transform:translateY(-4px); }
  .people-card img { width:100px; height:100px; border-radius:50%; object-fit:cover; margin:0 auto 12px; border:3px solid var(--gold); }
  .people-card h5 { font-size:13.5px; color:var(--navy); }
  .people-card span { font-size:12px; color:#888; }

  .moments-grid { display:grid; grid-template-columns:repeat(3,1fr); gap:20px; }
  .moment-card { background:#fff; border:1px solid #eee; border-radius:12px; overflow:hidden; transition:transform .25s, box-shadow .25s; box-shadow:0 3px 14px rgba(20,25,60,.04); }
  .moment-card:hover { transform:translateY(-6px); box-shadow:0 14px 30px rgba(20,25,60,.12); }
  .moment-card .img-wrap { overflow:hidden; height:180px; }
  .moment-card img { width:100%; height:100%; object-fit:cover; transition:transform .4s; }
  .moment-card:hover img { transform:scale(1.08); }
  .moment-card .caption { padding:14px 16px; font-size:13.5px; color:#4a4f63; }

  .bg-alt { background:var(--bg-soft); border-radius:16px; }

  /* ===== Footer (same as home) ===== */
  footer { background:linear-gradient(160deg, var(--navy) 0%, #060c30 100%); color:#c7ceec; padding:50px 24px 24px; margin-top:20px; }
  /* ===== Footer — matches navbar/dropdown design ===== */
  footer { background:#fff; border-top:1px solid #f0f0f3; margin-top:30px; }
  .footer-brand-row { display:flex; align-items:center; justify-content:space-between; padding:28px 32px; max-width:1240px; margin:0 auto; flex-wrap:wrap; gap:20px; }
  .footer-brand-left { display:flex; align-items:center; gap:14px; }
  .footer-tagline { font-size:12.5px; color:#999; margin-top:2px; }
  .footer-social-row { display:flex; align-items:center; gap:10px; }
  .footer-social-row .icon-btn { width:38px; height:38px; border-radius:50%; background:var(--bg-soft); font-size:15px; color:var(--navy); display:flex; align-items:center; justify-content:center; transition:.2s; }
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
  @media (max-width:1100px) { .footer-groups { grid-template-columns:repeat(3,1fr); } }
  @media (max-width:700px) { .footer-groups { grid-template-columns:1fr 1fr; } .footer-brand-row { justify-content:center; text-align:center; } .footer-bottom-bar { flex-direction:column; text-align:center; } }
  @media (max-width:460px) { .footer-groups { grid-template-columns:1fr; } }

  /* ================= RESPONSIVE ================= */
  @media (max-width: 960px) {
    .two-col, .badge-grid, .people-grid, .moments-grid { grid-template-columns:repeat(2,1fr); }
    .gallery-grid { grid-template-columns:repeat(3,1fr); }
    .profile-hero-inner { gap:30px; }
    .profile-hero h1 { font-size:32px; }
  }

  @media (max-width: 700px) {
    .menu-toggle { display:flex; }
    .cat-nav { display:none; flex-direction:column; text-align:center; gap:14px; padding:18px; }
    .cat-nav.open { display:flex; }
    .region-nav a { min-width:33.3%; font-size:11.5px; padding:9px 2px; }
    .profile-hero-inner { flex-direction:column; text-align:center; }
    .contact-chips { justify-content:center; }
    .motto { margin-left:auto; margin-right:auto; border-left:none; border-top:3px solid var(--red); padding-left:0; padding-top:12px; }
    .two-col, .badge-grid, .gallery-grid, .people-grid, .moments-grid { grid-template-columns:repeat(2,1fr); }
    .field-row { flex-direction:column; gap:2px; }
    .field-label { width:auto; }
    .section-pad, .section { padding:30px 0; }
    .logo-text { font-size:16px; padding:7px 14px; }
    .footer-groups { grid-template-columns:1fr 1fr; }
    .top-strip { flex-direction:column; align-items:flex-start; gap:3px; font-size:11px; }
  }

  @media (max-width: 480px) {
    .gallery-grid, .people-grid, .moments-grid, .badge-grid { grid-template-columns:1fr 1fr; }
    .moments-grid { grid-template-columns:1fr; }
    .profile-pic { width:150px; height:150px; }
    .profile-hero h1 { font-size:26px; }
  }
</style>
</head>
<body>

<?php
  $imgOrPlaceholder = function ($path, $fallback = 'https://placehold.co/220x220?text=Photo') {
      if (!$path) return $fallback;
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

  <div class="breadcrumb">
    <a href="<?= base_url() ?>">Home</a> &nbsp;/&nbsp; <a href="<?= base_url('entrepreneurs') ?>">Entrepreneurs</a> &nbsp;/&nbsp; <?= esc($entrepreneur['name']) ?>
  </div>

  <!-- Profile Hero -->
  <div class="profile-hero">
    <div class="profile-hero-inner">
      <div class="profile-pic-wrap">
        <img class="profile-pic" src="<?= esc($imgOrPlaceholder($entrepreneur['photo'], 'https://placehold.co/220x220/f5c400/0b1440?text=Photo')) ?>" alt="Profile Picture">
      </div>
      <div>
        <h1><?= esc($entrepreneur['name']) ?></h1>
        <?php if (!empty($entrepreneur['designation'])): ?><div class="designation"><?= esc($entrepreneur['designation']) ?></div><?php endif; ?>
        <div class="contact-chips">
          <?php if (!empty($entrepreneur['address'])): ?><span>📍 <?= esc($entrepreneur['address']) ?></span><?php endif; ?>
          <?php if (!empty($entrepreneur['phone'])): ?><span>📞 <?= esc($entrepreneur['phone']) ?></span><?php endif; ?>
          <?php if (!empty($entrepreneur['email'])): ?><span>✉ <?= esc($entrepreneur['email']) ?></span><?php endif; ?>
        </div>
        <?php if (!empty($entrepreneur['motto'])): ?><div class="motto">"<?= esc($entrepreneur['motto']) ?>"</div><?php endif; ?>
      </div>
    </div>
  </div>

  <!-- About / Basic Details -->
  <div class="wrap section">
    <h2 class="section-title">Profile Overview</h2>
    <div class="two-colx">
      <div class="card-box">
        <div class="field-row"><div class="field-label">Name</div><div class="field-value"><?= esc($entrepreneur['name']) ?></div></div>
        <?php if (!empty($entrepreneur['education'])): ?><div class="field-row"><div class="field-label">Education</div><div class="field-value"><?= esc($entrepreneur['education']) ?></div></div><?php endif; ?>
        <?php if (!empty($entrepreneur['designation'])): ?><div class="field-row"><div class="field-label">Designation</div><div class="field-value"><?= esc($entrepreneur['designation']) ?></div></div><?php endif; ?>
        <?php if (!empty($entrepreneur['address'])): ?><div class="field-row"><div class="field-label">Address</div><div class="field-value"><?= esc($entrepreneur['address']) ?></div></div><?php endif; ?>
        <?php if (!empty($entrepreneur['phone'])): ?><div class="field-row"><div class="field-label">Tel</div><div class="field-value"><?= esc($entrepreneur['phone']) ?></div></div><?php endif; ?>
        <?php if (!empty($entrepreneur['email'])): ?><div class="field-row"><div class="field-label">Email</div><div class="field-value"><?= esc($entrepreneur['email']) ?></div></div><?php endif; ?>
      </div>
      <div class="card-box">
        <h3>Profile Description</h3>
        <p class="desc-text"><?= nl2br(esc($entrepreneur['description'] ?? '')) ?></p>
      </div>
    </div>
  </div>

  <!-- Company Details -->
  <?php if (!empty($entrepreneur['company_name']) || !empty($entrepreneur['company_industry'])): ?>
  <div class="wrap section">
    <div class="bg-alt" style="padding:36px;">
      <h2 class="section-title">Company Details</h2>
      <div class="card-box">
        <?php if (!empty($entrepreneur['company_name'])): ?><div class="field-row"><div class="field-label">Company Name</div><div class="field-value"><?= esc($entrepreneur['company_name']) ?></div></div><?php endif; ?>
        <?php if (!empty($entrepreneur['company_industry'])): ?><div class="field-row"><div class="field-label">Industry</div><div class="field-value"><?= esc($entrepreneur['company_industry']) ?></div></div><?php endif; ?>
        <?php if (!empty($entrepreneur['company_founded'])): ?><div class="field-row"><div class="field-label">Founded</div><div class="field-value"><?= esc($entrepreneur['company_founded']) ?></div></div><?php endif; ?>
        <?php if (!empty($entrepreneur['company_hq'])): ?><div class="field-row"><div class="field-label">Headquarters</div><div class="field-value"><?= esc($entrepreneur['company_hq']) ?></div></div><?php endif; ?>
        <?php if (!empty($entrepreneur['company_website'])): ?><div class="field-row"><div class="field-label">Website</div><div class="field-value"><?= esc($entrepreneur['company_website']) ?></div></div><?php endif; ?>
      </div>
    </div>
  </div>
  <?php endif; ?>

  <!-- Achievements -->
  <?php if (!empty($entrepreneur['achievements'])): ?>
  <div class="wrap section">
    <h2 class="section-title">Achievements</h2>
    <div class="badge-grid">
      <?php foreach ($entrepreneur['achievements'] as $a): ?>
      <div class="badge-card"><div class="badge-icon"><?= esc($a['badge_label'] ?: '★') ?></div><h4><?= esc($a['title']) ?></h4><p><?= esc($a['description']) ?></p></div>
      <?php endforeach; ?>
    </div>
  </div>
  <?php endif; ?>

  <!-- Awards Received -->
  <?php if (!empty($entrepreneur['awards'])): ?>
  <div class="wrap section">
    <div class="bg-alt" style="padding:36px;">
      <h2 class="section-title">Awards Received</h2>
      <div class="badge-grid">
        <?php foreach ($entrepreneur['awards'] as $a): ?>
        <div class="badge-card"><div class="badge-icon"><?= esc($a['icon'] ?: '🏆') ?></div><h4><?= esc($a['name']) ?></h4><p><?= esc($a['organization']) ?></p></div>
        <?php endforeach; ?>
      </div>
    </div>
  </div>
  <?php endif; ?>

  <!-- Photo Gallery -->
  <?php if (!empty($entrepreneur['gallery'])): ?>
  <div class="wrap section">
    <h2 class="section-title">Photo Gallery</h2>
    <div class="gallery-grid">
      <?php foreach ($entrepreneur['gallery'] as $g): ?>
      <div class="g-item"><img src="<?= esc($imgOrPlaceholder($g['image'])) ?>" alt=""></div>
      <?php endforeach; ?>
    </div>
  </div>
  <?php endif; ?>

  <!-- Family -->
  <?php if (!empty($entrepreneur['family'])): ?>
  <div class="wrap section">
    <div class="bg-alt" style="padding:36px;">
      <h2 class="section-title">Family</h2>
      <div class="people-grid">
        <?php foreach ($entrepreneur['family'] as $f): ?>
        <div class="people-card">
          <img src="<?= esc($imgOrPlaceholder($f['photo'], 'https://placehold.co/100x100?text=Photo')) ?>" alt="">
          <h5><?= esc($f['name']) ?></h5><span><?= esc($f['relation']) ?></span>
        </div>
        <?php endforeach; ?>
      </div>
    </div>
  </div>
  <?php endif; ?>

  <!-- Special Moments -->
  <?php if (!empty($entrepreneur['moments'])): ?>
  <div class="wrap section">
    <h2 class="section-title">Special Moments</h2>
    <div class="moments-grid">
      <?php foreach ($entrepreneur['moments'] as $m): ?>
      <div class="moment-card">
        <div class="img-wrap"><img src="<?= esc($imgOrPlaceholder($m['image'])) ?>" alt=""></div>
        <div class="caption"><?= esc($m['caption']) ?></div>
      </div>
      <?php endforeach; ?>
    </div>
  </div>
  <?php endif; ?>

  <?= view('front/_footer', [
      'footer'       => $footer ?? [],
      'footerBrand'  => $footerBrand ?? [],
      'footerSocial' => $footerSocial ?? [],
      'footerLegal'  => $footerLegal ?? [],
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
  </script>

</body>
</html>
