<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?= esc($page['title']) ?> - <?= esc(\App\Libraries\SiteInfo::get('site_name')) ?></title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600;700;800&family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
<style>
  :root { --navy:#0b1440; --navy-light:#152363; --red:#e8232a; --red-dark:#c81212; --gold:#f5c400; --gray-text:#5a6072; --bg-soft:#f5f6fa; }
  * { box-sizing:border-box; margin:0; padding:0; }
  body { font-family:'Inter', Arial, sans-serif; color:#22263a; background:#fff; }
  a { text-decoration:none; color:inherit; }
  h1, h2 { font-family:'Playfair Display', serif; color:var(--navy); }
  .text-page { max-width:780px; margin:0 auto; padding:44px 20px 20px; }
  .text-page h1 { font-size:clamp(28px, 5vw, 40px); line-height:1.25; margin-bottom:8px; }
  .text-date { font-size:14px; color:var(--gray-text); margin-bottom:28px; }
  .text-body { font-size:16.5px; line-height:1.75; color:#33384d; }
  .text-body p { margin-bottom:16px; }
  .text-body h2 { font-size:22px; line-height:1.35; margin:32px 0 10px; }
  .text-body ul { margin:0 0 18px 22px; }
  .text-body li { margin-bottom:8px; }
  .text-body a { color:var(--red-dark); font-weight:600; text-decoration:underline; text-underline-offset:3px; }
</style>
<?= view('front/_site_css') ?>
</head>
<body>

  <?= view('front/_header', ['nav' => $nav]) ?>

  <main class="text-page">
    <h1><?= esc($page['title']) ?></h1>
    <?php if (!empty($page['updated_at'])): ?><div class="text-date">Last updated: <?= esc(date('d F Y', strtotime($page['updated_at']))) ?></div><?php endif; ?>
    <div class="text-body"><?= \App\Libraries\TextFormat::toHtml($page['content']) ?></div>
  </main>

  <?= view('front/_footer', [
      'footer'       => $footer ?? [],
      'footerBrand'  => $footerBrand ?? [],
      'footerSocial' => $footerSocial ?? [],
      'footerLegal'  => $footerLegal ?? [],
  ]) ?>

</body>
</html>
