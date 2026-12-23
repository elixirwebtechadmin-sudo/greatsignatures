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
</style>
<?= view('front/_site_css') ?>
</head>
<body>

  <?= view('front/_header', ['nav' => $nav]) ?>

  <main class="text-page">
    <h1><?= esc($page['title']) ?></h1>
    <?php if (!empty($page['updated_at'])): ?><div class="text-date">Last updated: <?= esc(date('d F Y', strtotime($page['updated_at']))) ?></div><?php endif; ?>
    <?php $layout = $page['layout'] ?? 'text'; ?>
    <?php if ($layout === 'text'): ?>
      <div class="text-body"><?= \App\Libraries\TextFormat::toHtml($page['content']) ?></div>
    <?php else: ?>
      <?php ['intro' => $intro, 'items' => $items] = \App\Libraries\TextFormat::listItems($page['content']); ?>
      <?php if ($intro !== ''): ?><div class="text-body"><?= \App\Libraries\TextFormat::toHtml($intro) ?></div><?php endif; ?>
      <?php if (!$items): ?>
        <p class="list-empty">This list is being prepared. Please check back soon.</p>
      <?php elseif ($layout === 'az'): ?>
        <?php
          usort($items, static fn ($a, $b) => strcasecmp($a['title'], $b['title']));
          $groups = [];
          foreach ($items as $item) {
              $groups[mb_strtoupper(mb_substr($item['title'], 0, 1))][] = $item;
          }
        ?>
        <nav class="az-letters" aria-label="Jump to letter">
          <?php foreach (array_keys($groups) as $letter): ?><a href="#letter-<?= esc(bin2hex($letter), 'attr') ?>"><?= esc($letter) ?></a><?php endforeach; ?>
        </nav>
        <?php foreach ($groups as $letter => $list): ?>
          <section class="az-group" id="letter-<?= esc(bin2hex($letter), 'attr') ?>">
            <h2><?= esc($letter) ?></h2>
            <ul>
              <?php foreach ($list as $item): ?>
                <li><b><?= \App\Libraries\TextFormat::inline($item['title']) ?></b><?php if ($item['text'] !== ''): ?><span><?= \App\Libraries\TextFormat::inline($item['text']) ?></span><?php endif; ?></li>
              <?php endforeach; ?>
            </ul>
          </section>
        <?php endforeach; ?>
      <?php else: ?>
        <ol class="num-boxes">
          <?php foreach ($items as $i => $item): ?>
            <li><span class="num"><?= $i + 1 ?></span><div><b><?= \App\Libraries\TextFormat::inline($item['title']) ?></b><?php if ($item['text'] !== ''): ?><p><?= \App\Libraries\TextFormat::inline($item['text']) ?></p><?php endif; ?></div></li>
          <?php endforeach; ?>
        </ol>
      <?php endif; ?>
    <?php endif; ?>
  </main>

  <?= view('front/_footer', [
      'footer'       => $footer ?? [],
      'footerBrand'  => $footerBrand ?? [],
      'footerSocial' => $footerSocial ?? [],
      'footerLegal'  => $footerLegal ?? [],
  ]) ?>

</body>
</html>
