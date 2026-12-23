<?php
$e     = $entrepreneur;
$image = static fn ($path) => page_url($path);

// Buttons only for details that really work as a link
$phoneDigits = preg_replace('/[^\d+]/', '', (string) $e['phone']);
$phoneLink   = preg_match('/^\+?\d{6,15}$/', $phoneDigits) ? 'tel:' . $phoneDigits : null;
$emailLink   = filter_var($e['email'], FILTER_VALIDATE_EMAIL) ? 'mailto:' . $e['email'] : null;
$website     = trim((string) $e['company_website']);
$siteLink    = preg_match('~^(https?://)?([\w-]+\.)+[a-z]{2,}([/?#]\S*)?$~i', $website)
    ? (stripos($website, 'http') === 0 ? $website : 'https://' . $website) : null;

$personFacts = array_filter([
    'Education' => $e['education'],
    'Location'  => $e['address'],
    'Phone'     => $e['phone'],
    'Email'     => $e['email'],
]);
$companyFacts = array_filter([
    'Company'      => $e['company_name'],
    'Industry'     => $e['company_industry'],
    'Founded'      => $e['company_founded'],
    'Headquarters' => $e['company_hq'],
    'Website'      => $website,
]);
$factLinks = ['Phone' => $phoneLink, 'Email' => $emailLink, 'Website' => $siteLink];

$initials = implode('', array_map(static fn ($w) => mb_substr($w, 0, 1), array_slice(preg_split('/\s+/', trim($e['name'])), 0, 2)));
$summary  = mb_substr(trim(preg_replace('/\s+/', ' ', (string) ($e['description'] ?: $e['designation']))), 0, 160);
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?= esc($e['name']) ?> - <?= esc(\App\Libraries\SiteInfo::get('site_name')) ?></title>
<meta name="description" content="<?= esc($summary, 'attr') ?>">
<meta property="og:title" content="<?= esc($e['name'], 'attr') ?>">
<?php if ($e['photo']): ?><meta property="og:image" content="<?= esc($image($e['photo']), 'attr') ?>"><?php endif; ?>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Herr+Von+Muellerhoff&family=Playfair+Display:wght@600;700;800&family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
<style>
  :root { --navy:#0b1440; --navy-light:#152363; --red:#e8232a; --red-dark:#c81212; --gold:#f5c400; --gray-text:#555b6e; --bg-soft:#f0f2f8; --line:#dfe3ee; --photo:340px; --gap:64px; }
  * { box-sizing:border-box; margin:0; padding:0; }
  body { font-family:'Inter', Arial, sans-serif; color:#22263a; background:#fff; }
  a { text-decoration:none; color:inherit; }
  img { max-width:100%; display:block; }
  h1, h2, h3 { font-family:'Playfair Display', Georgia, serif; color:var(--navy); }

  .p-grid { max-width:1180px; margin:0 auto; padding:0 var(--side); display:grid; grid-template-columns:var(--photo) minmax(0,1fr); column-gap:var(--gap); }

  /* Opening: portrait and name. The portrait hangs over the edge into the page below. */
  .p-hero { background:var(--navy); color:#fff; }
  .p-crumbs { max-width:1180px; margin:0 auto; padding:18px var(--side) 0; font-size:14px; color:#b9c1e4; }
  .p-crumbs a { display:inline-block; padding:6px 0; text-decoration:underline; text-underline-offset:3px; }
  .p-crumbs a:hover { color:#fff; }
  .p-portrait { aspect-ratio:4/5; width:100%; margin:26px 0 -96px; align-self:end; position:relative; z-index:1; border-bottom:6px solid var(--gold); background:var(--navy-light); overflow:hidden; }
  .p-portrait img { width:100%; height:100%; object-fit:cover; object-position:center 20%; }
  .p-initials { width:100%; height:100%; display:flex; align-items:center; justify-content:center; font:700 104px/1 'Playfair Display', Georgia, serif; color:var(--gold); }
  .p-title { align-self:end; padding:34px 0 44px; min-width:0; }
  .p-title h1 { color:#fff; font-size:clamp(38px, 6.2vw, 76px); line-height:1.05; font-weight:700; overflow-wrap:break-word; }
  .p-role { font-size:19px; line-height:1.5; color:var(--gold); font-weight:600; margin-top:16px; max-width:34em; }
  .p-actions { display:flex; flex-wrap:wrap; gap:10px; margin-top:28px; }
  .p-actions a, .p-actions button { font:700 15px/1 'Inter', Arial, sans-serif; padding:15px 22px; border-radius:4px; border:1px solid #6f7bb0; background:transparent; color:#fff; cursor:pointer; }
  .p-actions a:hover, .p-actions button:hover { border-color:#fff; background:var(--navy-light); }
  .p-actions .p-main-action { background:var(--gold); border-color:var(--gold); color:var(--navy); }
  .p-actions .p-main-action:hover { background:#ffd633; border-color:#ffd633; }

  /* Below: facts beside the story */
  .p-body { grid-template-areas:"facts intro" "facts rest"; grid-template-rows:auto 1fr; padding-bottom:40px; }
  .p-facts { grid-area:facts; padding-top:134px; }
  .p-intro { grid-area:intro; padding-top:56px; }
  .p-rest { grid-area:rest; min-width:0; }

  .p-facts h2 { font-size:21px; padding-bottom:12px; border-bottom:2px solid var(--navy); }
  .p-facts dl { margin-bottom:38px; }
  .p-facts dl > div { padding:13px 0; border-bottom:1px solid var(--line); }
  .p-facts dt { font-size:13.5px; color:var(--gray-text); margin-bottom:3px; }
  .p-facts dd { font-size:16px; font-weight:600; line-height:1.45; color:var(--navy); overflow-wrap:anywhere; }
  .p-facts dd a { text-decoration:underline; text-underline-offset:3px; }
  .p-facts dd a:hover { color:var(--red-dark); }

  /* The signed statement */
  .p-quote blockquote { font:600 clamp(24px, 3.1vw, 36px)/1.4 'Playfair Display', Georgia, serif; color:var(--navy); text-wrap:balance; }
  .p-signature { display:inline-block; max-width:100%; margin-top:14px; padding:0 34px 0 16px; font:400 clamp(62px, 8vw, 96px)/1.05 'Herr Von Muellerhoff', 'Playfair Display', cursive; color:var(--navy); border-bottom:2px solid var(--red); overflow-wrap:break-word; }
  .p-bio { font-size:18px; line-height:1.8; color:#33384d; max-width:40em; }
  .p-quote + .p-bio { margin-top:46px; }
  .p-bio p + p { margin-top:18px; }

  .p-section { margin-top:64px; }
  .p-section > h2 { font-size:clamp(26px, 3.2vw, 34px); line-height:1.2; margin-bottom:22px; }

  .p-achievements { list-style:none; border-top:2px solid var(--navy); }
  .p-achievements li { display:grid; grid-template-columns:88px minmax(0,1fr); gap:20px; align-items:baseline; padding:22px 0; border-bottom:1px solid var(--line); }
  .p-mark { font:700 34px/1 'Playfair Display', Georgia, serif; color:var(--red-dark); overflow-wrap:anywhere; }
  .p-achievements h3 { font-size:21px; line-height:1.3; }
  .p-achievements p { margin-top:6px; font-size:16px; line-height:1.6; color:var(--gray-text); }

  .p-awards { list-style:none; background:var(--navy); color:#fff; padding:14px 34px; display:grid; grid-template-columns:repeat(auto-fit, minmax(240px, 1fr)); column-gap:40px; }
  .p-awards li { display:flex; gap:18px; align-items:center; padding:22px 0; }
  .p-award-icon { font-size:36px; line-height:1; flex-shrink:0; }
  .p-awards h3 { color:#fff; font-size:19px; line-height:1.35; }
  .p-awards p { font-size:15px; color:#c3cae8; margin-top:4px; line-height:1.45; }

  .p-photo { display:block; width:100%; padding:0; border:0; background:var(--bg-soft); cursor:zoom-in; overflow:hidden; }
  .p-photo img { width:100%; height:100%; object-fit:cover; }
  .p-photo:hover img { filter:brightness(1.08); }
  .p-gallery { display:grid; grid-template-columns:repeat(6, 1fr); gap:10px; }
  .p-gallery .p-photo { grid-column:span 2; aspect-ratio:4/3; }
  .p-gallery .p-photo:first-child { grid-column:span 6; aspect-ratio:16/9; }
  .p-gallery.is-even .p-photo:first-child, .p-gallery.is-even .p-photo:nth-child(2) { grid-column:span 3; aspect-ratio:4/3; }
  .p-gallery.is-threes .p-photo:first-child { grid-column:span 2; aspect-ratio:4/3; }

  .p-moments { display:grid; grid-template-columns:repeat(auto-fit, minmax(260px, 1fr)); gap:30px 24px; }
  .p-moments figcaption { padding-top:12px; font-size:16px; line-height:1.55; color:#33384d; }
  .p-moments .p-photo { aspect-ratio:16/9; }

  .p-family { list-style:none; display:flex; flex-wrap:wrap; gap:26px 40px; }
  .p-family li { display:flex; align-items:center; gap:16px; }
  .p-family img, .p-family .p-noimg { width:76px; height:76px; border-radius:50%; object-fit:cover; background:var(--bg-soft); flex-shrink:0; }
  .p-family .p-noimg { display:flex; align-items:center; justify-content:center; font:700 28px/1 'Playfair Display', Georgia, serif; color:var(--navy); }
  .p-family b { display:block; font-size:17px; color:var(--navy); }
  .p-family span { font-size:15px; color:var(--gray-text); }

  /* Full-screen photo viewer */
  .p-viewer { margin:auto; border:0; background:transparent; width:100vw; height:100vh; height:100dvh; max-width:none; max-height:none; color:#fff; }
  .p-viewer::backdrop { background:rgba(5,9,32,.94); }
  .p-viewer[open] { display:grid; grid-template-rows:minmax(0,1fr) auto; }
  .p-viewer img { margin:auto; max-width:min(1200px, 94vw); max-height:100%; padding-top:24px; object-fit:contain; }
  .p-viewer-bar { display:flex; flex-wrap:wrap; align-items:center; justify-content:center; gap:10px; padding:16px; }
  .p-viewer-bar p { flex:1 1 100%; text-align:center; font-size:16px; line-height:1.5; }
  .p-viewer-bar button { font:600 15px/1 'Inter', Arial, sans-serif; padding:14px 20px; border-radius:4px; border:1px solid #6f7bb0; background:var(--navy); color:#fff; cursor:pointer; }

  /* Tall screens: the facts stay in view beside a long story */
  @media (min-width:761px) and (min-height:880px) { .p-facts { align-self:start; position:sticky; top:-100px; } }
  @media (max-width:1000px) { :root { --photo:250px; --gap:40px; } }
  @media (max-width:760px) {
    .p-grid { grid-template-columns:minmax(0,1fr); }
    .p-hero .p-portrait { margin:18px 0 0; max-width:420px; aspect-ratio:1/1; }
    .p-title { padding:26px 0 34px; }
    .p-role { font-size:17px; margin-top:12px; }
    .p-actions a, .p-actions button { flex:1 1 auto; text-align:center; }
    .p-body { grid-template-areas:"intro" "facts" "rest"; grid-template-rows:none; }
    .p-intro { padding-top:38px; }
    .p-facts { padding-top:48px; }
    .p-facts dl { margin-bottom:30px; }
    .p-rest > .p-section:first-child { margin-top:26px; }
    .p-section { margin-top:50px; }
    .p-bio { font-size:17px; }
    .p-achievements li { grid-template-columns:56px minmax(0,1fr); gap:14px; }
    .p-mark { font-size:27px; }
    .p-awards { padding:8px 20px; }
    .p-gallery .p-photo:nth-child(n) { grid-column:span 3; aspect-ratio:1/1; }
    .p-gallery .p-photo:last-child:nth-child(odd) { grid-column:span 6; aspect-ratio:16/9; }
  }
</style>
<?= view('front/_site_css') ?>
</head>
<body>

  <?= view('front/_header', ['nav' => $nav]) ?>
  <?= view('front/_sig_banner') ?>

  <main>
    <section class="p-hero">
      <div class="p-crumbs"><a href="<?= base_url() ?>">Home</a> &nbsp;/&nbsp; <a href="<?= base_url('business-profiles') ?>">Business Profiles</a></div>
      <div class="p-grid">
        <div class="p-portrait">
          <?php if ($e['photo']): ?>
            <img src="<?= esc($image($e['photo'])) ?>" alt="Portrait of <?= esc($e['name'], 'attr') ?>">
          <?php else: ?>
            <div class="p-initials" aria-hidden="true"><?= esc($initials) ?></div>
          <?php endif; ?>
        </div>
        <div class="p-title">
          <h1><?= esc($e['name']) ?></h1>
          <?php if ($e['designation']): ?><p class="p-role"><?= esc($e['designation']) ?></p><?php endif; ?>
          <div class="p-actions">
            <?php if ($emailLink): ?><a class="p-main-action" href="<?= esc($emailLink) ?>">Send email</a><?php endif; ?>
            <?php if ($phoneLink): ?><a href="<?= esc($phoneLink) ?>">Call</a><?php endif; ?>
            <?php if ($siteLink): ?><a href="<?= esc($siteLink) ?>" target="_blank" rel="noopener">Visit website</a><?php endif; ?>
            <button type="button" id="shareProfile">Share profile</button>
          </div>
        </div>
      </div>
    </section>

    <div class="p-grid p-body">
      <aside class="p-facts" aria-label="Key facts">
        <?php foreach (['Personal details' => $personFacts, 'Company details' => $companyFacts] as $heading => $facts): ?>
          <?php if ($facts): ?>
          <h2><?= $heading ?></h2>
          <dl>
            <?php foreach ($facts as $label => $value): ?>
            <div><dt><?= $label ?></dt><dd><?php if (!empty($factLinks[$label])): ?><a href="<?= esc($factLinks[$label]) ?>"<?= $label === 'Website' ? ' target="_blank" rel="noopener"' : '' ?>><?= esc($value) ?></a><?php else: ?><?= esc($value) ?><?php endif; ?></dd></div>
            <?php endforeach; ?>
          </dl>
          <?php endif; ?>
        <?php endforeach; ?>
      </aside>

      <div class="p-intro">
        <?php if ($e['motto']): ?>
        <figure class="p-quote">
          <blockquote>“<?= esc(trim($e['motto'], " \"“”")) ?>”</blockquote>
          <figcaption class="p-signature"><?= esc($e['name']) ?></figcaption>
        </figure>
        <?php endif; ?>
        <?php if (trim((string) $e['description']) !== ''): ?>
        <div class="p-bio"><?= \App\Libraries\TextFormat::toHtml($e['description']) ?></div>
        <?php endif; ?>
      </div>

      <div class="p-rest">
        <?php if ($e['achievements']): ?>
        <section class="p-section">
          <h2>Achievements</h2>
          <ul class="p-achievements">
            <?php foreach ($e['achievements'] as $a): ?>
            <li><span class="p-mark"><?= esc($a['badge_label'] ?: '★') ?></span><div><h3><?= esc($a['title']) ?></h3><?php if ($a['description']): ?><p><?= esc($a['description']) ?></p><?php endif; ?></div></li>
            <?php endforeach; ?>
          </ul>
        </section>
        <?php endif; ?>

        <?php if ($e['awards']): ?>
        <section class="p-section">
          <h2>Awards</h2>
          <ul class="p-awards">
            <?php foreach ($e['awards'] as $a): ?>
            <li><span class="p-award-icon" aria-hidden="true"><?= esc($a['icon'] ?: '🏆') ?></span><div><h3><?= esc($a['name']) ?></h3><?php if ($a['organization']): ?><p><?= esc($a['organization']) ?></p><?php endif; ?></div></li>
            <?php endforeach; ?>
          </ul>
        </section>
        <?php endif; ?>

        <?php if ($e['gallery']): ?>
        <?php
          // Fill whole rows whatever the number of photos
          $count  = count($e['gallery']);
          $layout = [0 => 'is-threes', 1 => '', 2 => 'is-even'][$count % 3];
        ?>
        <section class="p-section">
          <h2>Photos</h2>
          <div class="p-gallery <?= $layout ?>">
            <?php foreach ($e['gallery'] as $i => $g): ?>
            <button class="p-photo" type="button" aria-label="Open photo <?= $i + 1 ?> of <?= $count ?>"><img src="<?= esc($image($g['image'])) ?>" alt="" loading="lazy"></button>
            <?php endforeach; ?>
          </div>
        </section>
        <?php endif; ?>

        <?php if ($e['moments']): ?>
        <section class="p-section">
          <h2>Special moments</h2>
          <div class="p-moments">
            <?php foreach ($e['moments'] as $m): ?>
            <figure>
              <button class="p-photo" type="button" aria-label="Open photo" data-caption="<?= esc($m['caption'] ?? '', 'attr') ?>"><img src="<?= esc($image($m['image'])) ?>" alt="" loading="lazy"></button>
              <?php if ($m['caption']): ?><figcaption><?= esc($m['caption']) ?></figcaption><?php endif; ?>
            </figure>
            <?php endforeach; ?>
          </div>
        </section>
        <?php endif; ?>

        <?php if ($e['family']): ?>
        <section class="p-section">
          <h2>Family</h2>
          <ul class="p-family">
            <?php foreach ($e['family'] as $f): ?>
            <li>
              <?php if ($f['photo']): ?><img src="<?= esc($image($f['photo'])) ?>" alt="" loading="lazy"><?php else: ?><span class="p-noimg" aria-hidden="true"><?= esc(mb_substr($f['name'], 0, 1)) ?></span><?php endif; ?>
              <div><b><?= esc($f['name']) ?></b><span><?= esc($f['relation']) ?></span></div>
            </li>
            <?php endforeach; ?>
          </ul>
        </section>
        <?php endif; ?>
      </div>
    </div>
  </main>

  <dialog class="p-viewer" id="photoViewer" aria-label="Photo viewer">
    <img src="data:," alt="">
    <div class="p-viewer-bar">
      <p></p>
      <button type="button" data-step="-1">Previous</button>
      <button type="button" data-step="1">Next</button>
      <button type="button" data-close>Close</button>
    </div>
  </dialog>

  <?= view('front/_footer', [
      'footer'       => $footer ?? [],
      'footerBrand'  => $footerBrand ?? [],
      'footerSocial' => $footerSocial ?? [],
      'footerLegal'  => $footerLegal ?? [],
  ]) ?>

  <script>
    (function () {
      // Share: the phone's own share sheet where there is one, otherwise copy the link
      var share = document.getElementById('shareProfile');
      share.addEventListener('click', function () {
        var url = location.href.split('#')[0];
        function say(text) { share.textContent = text; setTimeout(function () { share.textContent = 'Share profile'; }, 2500); }
        if (navigator.share) { navigator.share({ title: document.title, url: url }).catch(function () {}); return; }
        if (navigator.clipboard) { navigator.clipboard.writeText(url).then(function () { say('Link copied'); }, function () { window.prompt('Copy this link', url); }); return; }
        window.prompt('Copy this link', url);
      });

      var viewer = document.getElementById('photoViewer'), photos = [].slice.call(document.querySelectorAll('.p-photo')), now = 0;
      if (!viewer.showModal) return;
      function show(i) {
        now = (i + photos.length) % photos.length;
        viewer.querySelector('img').src = photos[now].querySelector('img').src;
        viewer.querySelector('p').textContent = photos[now].dataset.caption || '';
      }
      photos.forEach(function (photo, i) { photo.addEventListener('click', function () { show(i); viewer.showModal(); }); });
      viewer.querySelectorAll('[data-step]').forEach(function (b) {
        b.hidden = photos.length < 2;
        b.addEventListener('click', function () { show(now + Number(b.dataset.step)); });
      });
      viewer.querySelector('[data-close]').addEventListener('click', function () { viewer.close(); });
      viewer.addEventListener('click', function (e) { if (e.target === viewer) viewer.close(); });
      viewer.addEventListener('keydown', function (e) {
        if (e.key === 'ArrowLeft') show(now - 1);
        if (e.key === 'ArrowRight') show(now + 1);
      });
      viewer.addEventListener('close', function () { photos[now].focus(); });
    })();
  </script>

</body>
</html>
