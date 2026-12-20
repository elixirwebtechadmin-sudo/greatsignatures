<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Entrepreneurs - Business Times UK</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600;700;800&family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
<style>
  :root { --navy:#0b1440; --navy-light:#152363; --red:#e8232a; --red-dark:#c81212; --gold:#f5c400; --gray-text:#5a6072; --bg-soft:#f0f2f8; }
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
  footer { background:linear-gradient(160deg, var(--navy) 0%, #060c30 100%); color:#c7ceec; padding:34px 24px; text-align:center; font-size:13px; margin-top:20px; }
  @media (max-width:900px) { .grid { grid-template-columns:repeat(2,1fr); } }
  @media (max-width:600px) { .grid { grid-template-columns:1fr; } }
</style>
</head>
<body>

  <div class="navbar">
    <a href="/" style="display:flex; align-items:center; gap:14px;">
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
      <a class="p-card" href="/entrepreneur/<?= esc($e['slug']) ?>">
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

  <footer>
    Great Signatures<br>
    info@greatsignatures.com
  </footer>

</body>
</html>
