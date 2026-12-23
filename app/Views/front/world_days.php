<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>World Days Calendar - <?= esc(\App\Libraries\SiteInfo::get('site_name')) ?></title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600;700;800&family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
<style>
  :root { --navy:#0b1440; --navy-light:#152363; --red:#e8232a; --red-dark:#c81212; --gold:#f5c400; --gray-text:#5a6072; --bg-soft:#f5f6fa; }
  * { box-sizing:border-box; margin:0; padding:0; }
  body { font-family:'Inter', Arial, sans-serif; color:#22263a; background:#fff; }
  a { text-decoration:none; color:inherit; }
  h1, h2 { font-family:'Playfair Display', serif; color:var(--navy); }
  .text-page { max-width:980px; margin:0 auto; padding:44px 20px 20px; }
  .text-page h1 { font-size:clamp(28px, 5vw, 40px); line-height:1.25; margin-bottom:8px; }
  .text-date { font-size:14px; color:var(--gray-text); margin-bottom:28px; }
  .text-body { font-size:16.5px; line-height:1.75; color:#33384d; }
  .text-body p { margin-bottom:16px; }
  .text-body h2 { font-size:22px; line-height:1.35; margin:32px 0 10px; }
  .text-body ul { margin:0 0 18px 22px; }
  .text-body li { margin-bottom:8px; }
  .list-empty { margin-top:20px; padding:22px; background:var(--bg-soft); border-radius:10px; font-size:16.5px; color:var(--gray-text); }
  .az-letters { display:flex; flex-wrap:wrap; gap:6px; margin:22px 0 8px; }
  .az-letters a { min-width:38px; padding:8px 10px; text-align:center; border-radius:6px; background:var(--navy); color:#fff; font-weight:700; }
  .az-letters a:hover { background:var(--red-dark); }
  .az-group { margin-top:28px; scroll-margin-top:16px; }
  .az-group h2 { font-size:30px; color:var(--red-dark); border-bottom:2px solid var(--navy); padding-bottom:6px; margin-bottom:6px; }
  .az-group ul { list-style:none; }
  .az-group li { padding:14px 0; border-bottom:1px solid #e3e6ef; font-size:16.5px; line-height:1.6; }
  .az-group li b { display:block; font-size:18px; color:var(--navy); }
  .az-group li span { color:#444a5e; }
  .num-boxes { list-style:none; display:grid; grid-template-columns:repeat(auto-fill, minmax(300px, 1fr)); gap:22px; margin-top:26px; }
  .num-boxes li { display:flex; gap:18px; align-items:flex-start; padding:26px 24px; border:2px solid #dfe3ee; border-radius:12px; background:#fff; }
  .num-boxes .num { flex-shrink:0; width:56px; height:56px; border-radius:50%; background:var(--navy); color:var(--gold); display:flex; align-items:center; justify-content:center; font:700 22px/1 'Playfair Display', Georgia, serif; }
  .num-boxes b { display:block; font-size:18px; line-height:1.35; color:var(--navy); margin-top:4px; }
  .num-boxes p { margin-top:6px; font-size:15.5px; line-height:1.6; color:#444a5e; }
  .text-body a { color:var(--red-dark); font-weight:600; text-decoration:underline; text-underline-offset:3px; }
  .wd-today { margin-top:22px; padding:22px 24px; background:var(--navy); color:#fff; border-radius:12px; border-left:6px solid var(--gold); }
  .wd-today b { display:block; color:var(--gold); font-size:15px; margin-bottom:6px; }
  .wd-today p { font:700 22px/1.35 'Playfair Display', Georgia, serif; }
  .wd-month { margin-top:34px; }
  .wd-month h2 { font-size:26px; color:var(--navy); border-bottom:2px solid var(--navy); padding-bottom:6px; }
  .wd-month ul { list-style:none; }
  .wd-month li { display:grid; grid-template-columns:64px minmax(0,1fr); gap:14px; padding:12px 0; border-bottom:1px solid #e3e6ef; font-size:16.5px; line-height:1.5; }
  .wd-month li.is-today { background:#fff7d6; border-radius:8px; padding-left:8px; padding-right:8px; }
  .wd-day { font:700 24px/1.1 'Playfair Display', Georgia, serif; color:var(--red-dark); }
  .wd-note { display:block; font-size:14px; color:var(--gray-text); }
</style>
<?= view('front/_site_css') ?>
</head>
<body>

  <?= view('front/_header', ['nav' => $nav]) ?>

  <?php
    $W = \App\Libraries\WorldDays::class;
    $today = $W::today(); $todays = $W::onToday(); $next = $W::upcoming(1);
    $months = [];
    foreach ($W::all() as $d) { $months[(int) $d['month']][] = $d; }
  ?>
  <main class="text-page">
    <h1>World Days Calendar</h1>
    <p class="text-date">International days through the year, from the United Nations list.</p>

    <div class="wd-today">
      <?php if ($todays): ?>
        <b>Today, <?= esc($today->format('j F')) ?></b>
        <?php foreach ($todays as $d): ?><p><?= esc($d['name']) ?></p><?php endforeach; ?>
      <?php elseif ($next): ?>
        <b>Coming up on <?= esc($W::label($next[0])) ?></b>
        <p><?= esc($next[0]['name']) ?></p>
      <?php endif; ?>
    </div>

    <?php foreach ($months as $m => $list): ?>
      <section class="wd-month" id="month-<?= $m ?>">
        <h2><?= date('F', mktime(0, 0, 0, $m, 1)) ?></h2>
        <ul>
          <?php foreach ($list as $d): ?>
            <?php $isToday = (int) $d['month'] === (int) $today->format('n') && (int) $d['day'] === (int) $today->format('j'); ?>
            <li class="<?= $isToday ? 'is-today' : '' ?>"><span class="wd-day"><?= (int) $d['day'] ?></span><span><?= esc($d['name']) ?><?php if (!empty($d['note'])): ?><span class="wd-note"><?= esc($d['note']) ?></span><?php endif; ?></span></li>
          <?php endforeach; ?>
        </ul>
      </section>
    <?php endforeach; ?>
  </main>

  <?= view('front/_footer', [
      'footer'       => $footer ?? [],
      'footerBrand'  => $footerBrand ?? [],
      'footerSocial' => $footerSocial ?? [],
      'footerLegal'  => $footerLegal ?? [],
  ]) ?>

</body>
</html>
