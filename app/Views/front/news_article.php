<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?= esc($article['title']) ?> - <?= esc(\App\Libraries\SiteInfo::get('site_name')) ?></title>
<meta name="description" content="<?= esc(mb_substr((string) $article['description'], 0, 160), 'attr') ?>">
<meta property="og:title" content="<?= esc($article['title'], 'attr') ?>">
<?php if (!empty($article['image_url'])): ?><meta property="og:image" content="<?= esc(page_url($article['image_url']), 'attr') ?>"><?php endif; ?>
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
  .card img { width:100%; height:100%; object-fit:cover; object-position:center 15%; transition:transform .4s ease; }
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
  .meta { font-size:12px; color:#6b7080; margin-bottom:8px; }
  .breadcrumb { font-size:14px; color:var(--gray-text); padding:12px var(--side); border-bottom:1px solid #eee; }
  .breadcrumb a { color:var(--red-dark); font-weight:700; }
  .article { max-width:780px; margin:0 auto; padding:36px 20px 10px; }
  .article h1 { font-size:clamp(25px, 4.5vw, 38px); line-height:1.25; color:var(--navy); margin-bottom:14px; }
  .article .meta { font-size:14px; margin-bottom:22px; }
  .article-img { width:100%; max-height:520px; object-fit:cover; object-position:center 15%; border-radius:12px; margin-bottom:24px; }
  .article-text { font-size:18px; line-height:1.75; color:#33384d; margin-bottom:26px; }
  .article-body { font-size:17px; line-height:1.8; color:#33384d; }
  .article-body p { margin-bottom:20px; }
  .article-body ul { margin:0 0 20px 22px; }
  .article-body a { color:var(--red-dark); text-decoration:underline; }
  .article-body h2 { font-size:24px; line-height:1.35; color:var(--navy); margin:32px 0 12px; }
  .article-source { background:var(--bg-soft); border-radius:12px; padding:18px 20px; display:flex; align-items:center; justify-content:space-between; gap:14px; flex-wrap:wrap; font-size:14.5px; line-height:1.5; }
  .article-source a { background:var(--navy); color:#fff; padding:12px 20px; border-radius:24px; font-weight:700; font-size:14px; }
  .more-title { font-size:24px; color:var(--navy); border-left:5px solid var(--red); padding-left:14px; margin-bottom:26px; }
</style>
<?= view('front/_site_css') ?>
</head>
<body>

  <?= view('front/_header', ['nav' => $nav]) ?>

  <div class="breadcrumb">
    <a href="<?= base_url() ?>">Home</a> &nbsp;/&nbsp; <a href="<?= base_url('news') ?>">News</a><?php if ($categoryUrl): ?> &nbsp;/&nbsp; <a href="<?= base_url($categoryUrl) ?>"><?= esc($article['category']) ?></a><?php endif; ?>
  </div>

  <article class="article">
    <h1><?= esc($article['title']) ?></h1>
    <div class="meta"><?= esc($article['source']) ?> · <?= esc(date('d M Y', strtotime($article['pub_date']))) ?></div>
    <?php if (!empty($article['image_url'])): ?><img class="article-img" src="<?= esc(page_url($article['image_url'])) ?>" alt=""><?php endif; ?>
    <?php if (!empty($article['description'])): ?><p class="article-text"<?= !empty($article['content']) ? ' style="font-weight:600"' : '' ?>><?= nl2br(esc($article['description'])) ?></p><?php endif; ?>
    <?php if (!empty($article['content'])): ?>
    <div class="article-body"><?= \App\Libraries\TextFormat::toHtml($article['content']) ?></div>
    <?php else: ?>
    <div class="article-source">
      <span><?= !empty($article['description']) ? 'This is a summary. ' : '' ?>The full story was published by <b><?= esc($article['source']) ?></b>.</span>
      <a href="<?= esc($article['link']) ?>" target="_blank" rel="noopener">Full story at <?= esc($article['source']) ?> ↗</a>
    </div>
    <?php endif; ?>
  </article>

  <?php if ($related): ?>
  <div class="section-pad">
    <h2 class="more-title">More <?= esc($article['category']) ?> news</h2>
    <div class="grid3">
      <?php foreach ($related as $a): ?>
      <?= view('front/_news_card', ['a' => $a]) ?>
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

</body>
</html>
