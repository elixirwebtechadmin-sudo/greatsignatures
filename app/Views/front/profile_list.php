<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Entrepreneurs - Business Times UK</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600;700;800&family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
<style>
  :root { --navy:#0b1440; --navy-light:#152363; --red:#e8232a; --red-dark:#c81212; --gold:#f5c400; --gray-text:#5a6072; --bg-soft:#f0f2f8; --promo-bg:#fdeaec; }
  * { box-sizing:border-box; margin:0; padding:0; }
  body { font-family:'Inter', Arial, sans-serif; color:#22263a; background:#fff; }
  a { text-decoration:none; color:inherit; }
  img { max-width:100%; display:block; }
  h1,h2 { font-family:'Playfair Display', serif; }
  .wrap { max-width:1240px; margin:0 auto; padding:0 20px; }
  .navbar { display:flex; align-items:center; gap:14px; padding:14px 32px; background:#fff; box-shadow:0 1px 3px rgba(0,0,0,.06); }
  .logo-badge { width:36px; height:36px; border-radius:50%; background:linear-gradient(135deg,var(--navy),var(--navy-light)); display:flex; align-items:center; justify-content:center; color:var(--gold); font-weight:800; }
  .logo-text { font-weight:800; font-size:19px; color:var(--navy); }
  .logo-text span { color:var(--red-dark); }
  .page-hero { background:linear-gradient(135deg, var(--navy) 0%, #060c30 100%); color:#fff; padding:50px 24px; text-align:center; }
  .page-hero h1 { font-size:32px; margin-bottom:8px; }
  .page-hero p { color:#cfd6f0; }
  .grid { display:grid; grid-template-columns:repeat(3,1fr); gap:24px; padding:44px 0; }
  .p-card { background:#fff; border:1px solid #eee; border-radius:12px; overflow:hidden; text-align:center; padding:26px 18px; transition:transform .25s, box-shadow .25s; box-shadow:0 3px 14px rgba(20,25,60,.05); }
  .p-card:hover { transform:translateY(-6px); box-shadow:0 14px 30px rgba(20,25,60,.12); }
  .p-card img { width:110px; height:110px; border-radius:50%; object-fit:cover; margin:0 auto 14px; border:3px solid var(--gold); }
  .p-card h3 { font-size:16px; color:var(--navy); margin-bottom:4px; }
  .p-card p { font-size:13px; color:var(--gray-text); }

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

  @media (max-width:900px) { .grid { grid-template-columns:repeat(2,1fr); } .footer-groups { grid-template-columns:repeat(3,1fr); } }
  @media (max-width:600px) { .grid { grid-template-columns:1fr; } .footer-groups { grid-template-columns:1fr 1fr; } .footer-brand-row { justify-content:center; text-align:center; } .footer-bottom-bar { flex-direction:column; text-align:center; } }
</style>
</head>
<body>

  <div class="navbar">
    <a href="<?= base_url() ?>" style="display:flex; align-items:center; gap:14px;">
      <div class="logo-badge">GS</div>
      <div class="logo-text">Great <span>Signatures</span></div>
    </a>
  </div>

  <div class="page-hero">
    <h1>Entrepreneur Profiles</h1>
    <p>Meet the business leaders featured by Great Signatures</p>
  </div>

  <div class="wrap">
    <div class="grid">
      <?php foreach ($entrepreneurs as $e): ?>
      <a class="p-card" href="<?= esc(base_url($e['slug'])) ?>">
        <img src="<?= esc($e['photo'] ? (strpos($e['photo'],'http')===0 ? $e['photo'] : base_url($e['photo'])) : 'https://placehold.co/220x220?text=Photo') ?>" alt="">
        <h3><?= esc($e['name']) ?></h3>
        <p><?= esc($e['designation']) ?></p>
      </a>
      <?php endforeach; ?>
      <?php if (empty($entrepreneurs)): ?>
        <p style="grid-column:1/-1; text-align:center; color:#888;">No profiles published yet.</p>
      <?php endif; ?>
    </div>
  </div>

  <?= view('front/_footer', [
      'footer'       => $footer ?? [],
      'footerBrand'  => $footerBrand ?? [],
      'footerSocial' => $footerSocial ?? [],
      'footerLegal'  => $footerLegal ?? [],
  ]) ?>

</body>
</html>
