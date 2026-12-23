<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Suggest a Profile, Get Paid - <?= esc(\App\Libraries\SiteInfo::get('site_name')) ?></title>
<meta name="description" content="Know someone who should appear on our platform? Suggest a profile and get paid.">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600;700;800&family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
<style>
  * { box-sizing:border-box; margin:0; padding:0; }
  body { font-family:'Inter', Arial, sans-serif; color:#22263a; background:#fff; }
  a { text-decoration:none; color:inherit; }
</style>
<?= view('front/_site_css') ?>
</head>
<body>

  <?= view('front/_header', ['nav' => $nav]) ?>

  <main>
    <?= view('front/_suggest_form', ['returnTo' => 'page']) ?>
  </main>

  <?= view('front/_footer', [
      'footer'       => $footer ?? [],
      'footerBrand'  => $footerBrand ?? [],
      'footerSocial' => $footerSocial ?? [],
      'footerLegal'  => $footerLegal ?? [],
  ]) ?>

</body>
</html>
