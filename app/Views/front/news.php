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

  /* ================= RESPONSIVE ================= */

  @media (max-width: 960px) {
    .grid3 { grid-template-columns:repeat(2,1fr); }
  }

  @media (max-width: 700px) {
    .grid3 { grid-template-columns:1fr; }
    .section-pad { padding:30px 16px; }
  }
  .page-hero { background:linear-gradient(135deg, var(--navy) 0%, #060c30 100%); color:#fff; padding:44px 24px; text-align:center; }
  .page-hero h1 { font-size:32px; }
  .meta { font-size:12px; color:#6b7080; margin-bottom:8px; }
  .pagination { display:flex; justify-content:center; gap:8px; list-style:none; margin-top:34px; }
  .pagination a { display:block; padding:8px 14px; border-radius:8px; background:var(--bg-soft); font-weight:600; font-size:14px; }
  .pagination .active a { background:var(--navy); color:#fff; }
</style>
<?= view('front/_site_css') ?>
</head>
<body>

  <?= view('front/_header', ['nav' => $nav]) ?>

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

</body>
</html>
