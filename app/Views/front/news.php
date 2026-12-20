<?php $heading = $category !== null ? (preg_match('/news$/i', $category) ? $category : $category . ' News') : 'Latest News'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?= esc($heading) ?> - Great Signatures</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600;700;800&family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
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

  /* ============ HERO (Tata AIA style banner) ============ */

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
    .footer-groups { grid-template-columns:repeat(2,1fr); }
    .footer-brand-row { justify-content:center; text-align:center; }
  }

  @media (max-width: 700px) {
    .navbar { padding:12px 16px; }
    .logo-text { font-size:15px; }
    .nav-right .btn-outline { display:none; }
    .grid3 { grid-template-columns:1fr; }
    .section-pad { padding:30px 16px; }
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
  .page-hero { background:linear-gradient(135deg, var(--navy) 0%, #060c30 100%); color:#fff; padding:44px 24px; text-align:center; }
  .page-hero h1 { font-size:32px; }
  .meta { font-size:12px; color:#6b7080; margin-bottom:8px; }
  .pagination { display:flex; justify-content:center; gap:8px; list-style:none; margin-top:34px; }
  .pagination a { display:block; padding:8px 14px; border-radius:8px; background:var(--bg-soft); font-weight:600; font-size:14px; }
  .pagination .active a { background:var(--navy); color:#fff; }
</style>
</head>
<body>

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

  <div class="page-hero"><h1><?= esc($heading) ?></h1></div>

  <div class="section-pad" data-live="news-list">
    <div class="grid3">
      <?php foreach ($articles as $a): ?>
      <div class="card">
        <?php if (!empty($a['image_url'])): ?><div class="img-wrap"><img src="<?= esc($a['image_url']) ?>" alt="" loading="lazy"></div><?php endif; ?>
        <div class="card-body">
          <div class="meta"><?= esc($a['source']) ?> · <?= esc(date('d M Y', strtotime($a['pub_date']))) ?></div>
          <h3><?= esc($a['title']) ?></h3>
          <p><?= esc($a['description']) ?></p>
          <a class="read-more" target="_blank" rel="noopener" href="<?= esc($a['link']) ?>">Read More</a>
        </div>
      </div>
      <?php endforeach; ?>
    </div>
    <?php if (empty($articles)): ?><p style="text-align:center; color:#6b7080;">No news here yet. Please check back soon.</p><?php endif; ?>
    <?= $pager->getPageCount() > 1 ? $pager->links() : '' ?>
  </div>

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
