<?php
$initials = static fn ($name) => implode('', array_map(static fn ($w) => mb_substr($w, 0, 1), array_slice(preg_split('/\s+/', trim($name)), 0, 2)));
$searchText = static fn ($e) => mb_strtolower(implode(' ', array_filter([$e['name'], $e['designation'], $e['company_name'], $e['company_industry'], $e['address'], $e['company_hq']])));

// The first profile (lowest Sort Order in the admin panel) is shown large
$featured = $entrepreneurs[0] ?? null;
$others   = array_slice($entrepreneurs, 1);
$email    = $footerBrand['email'] ?? '';
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Business Profiles - <?= esc(\App\Libraries\SiteInfo::get('site_name')) ?></title>
<meta name="description" content="Meet the business leaders featured by <?= esc(\App\Libraries\SiteInfo::get('site_name')) ?>.">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Herr+Von+Muellerhoff&family=Playfair+Display:wght@600;700;800&family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
<style>
  :root { --navy:#0b1440; --navy-light:#152363; --red:#e8232a; --red-dark:#c81212; --gold:#f5c400; --gray-text:#555b6e; --bg-soft:#f0f2f8; --line:#dfe3ee; }
  * { box-sizing:border-box; margin:0; padding:0; }
  body { font-family:'Inter', Arial, sans-serif; color:#22263a; background:#fff; }
  a { text-decoration:none; color:inherit; }
  img { max-width:100%; display:block; }
  h1, h2, h3 { font-family:'Playfair Display', Georgia, serif; color:var(--navy); }
  .l-in { max-width:1180px; margin:0 auto; padding:0 var(--side); }

  .l-hero { background:var(--navy); color:#fff; padding:52px 0 150px; }
  .l-hero.is-plain { padding-bottom:56px; }
  .l-hero h1 { color:#fff; font-size:clamp(38px, 6vw, 68px); line-height:1.08; font-weight:700; }
  .l-hero p { margin-top:14px; font-size:18px; line-height:1.6; color:#c3cae8; max-width:34em; }

  .l-portrait { display:block; aspect-ratio:4/5; overflow:hidden; background:var(--navy-light); border-bottom:5px solid var(--gold); }
  .l-portrait img { width:100%; height:100%; object-fit:cover; object-position:center 20%; transition:transform .35s; }
  .l-initials { width:100%; height:100%; display:flex; align-items:center; justify-content:center; font:700 72px/1 'Playfair Display', Georgia, serif; color:var(--gold); }

  .l-featured { display:grid; grid-template-columns:340px minmax(0,1fr); gap:0 56px; margin-top:-104px; }
  .l-featured:hover .l-portrait img, .l-card:hover .l-portrait img { transform:scale(1.03); }
  .l-featured-text { padding-top:140px; min-width:0; }
  .l-featured-text h2 { font-size:clamp(30px, 4vw, 46px); line-height:1.12; overflow-wrap:break-word; }
  .l-role { margin-top:8px; font-size:17px; font-weight:600; line-height:1.5; color:var(--red-dark); }
  .l-featured blockquote { margin-top:22px; font:600 clamp(19px, 2.1vw, 24px)/1.5 'Playfair Display', Georgia, serif; color:#33384d; max-width:30em; }
  .l-signature { display:inline-block; max-width:100%; margin-top:6px; padding:0 26px 0 14px; font:400 62px/1.1 'Herr Von Muellerhoff', 'Playfair Display', cursive; color:var(--navy); border-bottom:2px solid var(--red); overflow-wrap:break-word; }
  .l-button { display:inline-block; margin-top:28px; padding:15px 22px; border-radius:4px; background:var(--navy); color:#fff; font-size:15px; font-weight:700; }
  .l-featured:hover .l-button, .l-button:hover { background:var(--navy-light); }

  .l-bar { display:flex; flex-wrap:wrap; align-items:end; justify-content:space-between; gap:16px 30px; margin-top:72px; padding-bottom:16px; border-bottom:2px solid var(--navy); }
  .l-bar h2 { font-size:clamp(26px, 3.2vw, 34px); line-height:1.2; }
  .l-search label { display:block; font-size:14px; color:var(--gray-text); margin-bottom:6px; }
  .l-search input { width:320px; max-width:100%; padding:13px 14px; font:500 16px/1.2 'Inter', Arial, sans-serif; color:var(--navy); border:1px solid #8a92ad; border-radius:4px; background:#fff; }
  .l-search input:focus { outline:3px solid #7a9cff; outline-offset:1px; }
  .l-grid { display:grid; grid-template-columns:repeat(auto-fill, minmax(250px, 1fr)); gap:40px 28px; margin-top:32px; }
  .l-card h3 { margin-top:16px; font-size:22px; line-height:1.25; overflow-wrap:break-word; }
  .l-card:hover h3 { color:var(--red-dark); }
  .l-card p { margin-top:5px; font-size:15px; line-height:1.5; color:var(--gray-text); }
  .l-card .l-company { color:var(--navy); font-weight:600; }
  .l-empty { padding:40px 0; font-size:17px; line-height:1.6; color:var(--gray-text); }
  .l-empty[hidden], .l-card[hidden] { display:none; }

  .l-suggest { margin-top:72px; padding:30px 0; border-top:1px solid var(--line); display:flex; flex-wrap:wrap; align-items:center; justify-content:space-between; gap:18px 30px; }
  .l-suggest h2 { font-size:24px; line-height:1.3; }
  .l-suggest p { margin-top:6px; font-size:16px; line-height:1.6; color:var(--gray-text); }
  .l-suggest .l-button { margin-top:0; }

  @media (max-width:1000px) { .l-featured { grid-template-columns:270px minmax(0,1fr); gap:0 36px; } }
  @media (max-width:700px) {
    .l-hero { padding:36px 0 118px; }
    .l-hero.is-plain { padding-bottom:40px; }
    .l-hero p { font-size:16.5px; }
    .l-featured { grid-template-columns:minmax(0,1fr); margin-top:-84px; }
    .l-featured .l-portrait { max-width:420px; aspect-ratio:1/1; }
    .l-featured-text { padding-top:22px; }
    .l-bar { margin-top:54px; }
    .l-search, .l-search input { width:100%; }
    .l-grid { grid-template-columns:repeat(2, minmax(0,1fr)); gap:28px 14px; }
    .l-card h3 { font-size:18px; margin-top:12px; }
    .l-card p { font-size:14px; }
    .l-initials { font-size:50px; }
    .l-suggest { margin-top:50px; }
  }
  @media (prefers-reduced-motion:reduce) { .l-portrait img { transition:none; } }
</style>
<?= view('front/_site_css') ?>
</head>
<body>

  <?= view('front/_header', ['nav' => $nav ?? []]) ?>
  <?= view('front/_sig_banner') ?>

  <main>
    <section class="l-hero<?= $featured ? '' : ' is-plain' ?>">
      <div class="l-in">
        <h1>Business Profiles</h1>
        <p>Meet the business leaders featured by <?= esc(\App\Libraries\SiteInfo::get('site_name')) ?>.</p>
      </div>
    </section>

    <div class="l-in">
      <?php if ($featured): ?>
      <a class="l-featured" href="<?= base_url($featured['slug']) ?>">
        <span class="l-portrait">
          <?php if ($featured['photo']): ?><img src="<?= esc(page_url($featured['photo'])) ?>" alt=""><?php else: ?><span class="l-initials" aria-hidden="true"><?= esc($initials($featured['name'])) ?></span><?php endif; ?>
        </span>
        <div class="l-featured-text">
          <h2><?= esc($featured['name']) ?></h2>
          <?php if ($featured['designation']): ?><p class="l-role"><?= esc($featured['designation']) ?></p><?php endif; ?>
          <?php if ($featured['motto']): ?>
            <blockquote>“<?= esc(trim($featured['motto'], " \"")) ?>”</blockquote>
            <div class="l-signature" aria-hidden="true"><?= esc($featured['name']) ?></div><br>
          <?php endif; ?>
          <span class="l-button">Read full profile</span>
        </div>
      </a>
      <?php else: ?>
      <p class="l-empty">No profiles have been published yet. Please check back soon.</p>
      <?php endif; ?>

      <?php if ($others): ?>
      <div class="l-bar">
        <h2>More profiles</h2>
        <?php if (count($others) > 6): ?>
        <div class="l-search">
          <label for="profileSearch">Search by name, company or city</label>
          <input type="search" id="profileSearch" autocomplete="off">
        </div>
        <?php endif; ?>
      </div>
      <div class="l-grid" id="profileGrid">
        <?php foreach ($others as $e): ?>
        <a class="l-card" href="<?= base_url($e['slug']) ?>" data-search="<?= esc($searchText($e), 'attr') ?>">
          <span class="l-portrait">
            <?php if ($e['photo']): ?><img src="<?= esc(page_url($e['photo'])) ?>" alt="" loading="lazy"><?php else: ?><span class="l-initials" aria-hidden="true"><?= esc($initials($e['name'])) ?></span><?php endif; ?>
          </span>
          <h3><?= esc($e['name']) ?></h3>
          <?php if ($e['designation']): ?><p><?= esc($e['designation']) ?></p><?php endif; ?>
          <?php if ($e['company_name']): ?><p class="l-company"><?= esc($e['company_name']) ?></p><?php endif; ?>
        </a>
        <?php endforeach; ?>
      </div>
      <p class="l-empty" id="profileNone" role="status" hidden>No profile matches your search. Try a shorter name or a different city.</p>
      <?php endif; ?>

      <?php if ($email): ?>
      <section class="l-suggest">
        <div>
          <h2>Know someone who belongs here?</h2>
          <p>Tell us who they are and what they have built.</p>
        </div>
        <a class="l-button" href="mailto:<?= esc($email, 'attr') ?>?subject=Profile">Suggest a profile</a>
      </section>
      <?php endif; ?>
    </div>
  </main>

  <?= view('front/_footer', [
      'footer'       => $footer ?? [],
      'footerBrand'  => $footerBrand ?? [],
      'footerSocial' => $footerSocial ?? [],
      'footerLegal'  => $footerLegal ?? [],
  ]) ?>

  <script>
    (function () {
      var input = document.getElementById('profileSearch');
      if (!input) return;
      var cards = [].slice.call(document.querySelectorAll('#profileGrid .l-card')), none = document.getElementById('profileNone');
      input.addEventListener('input', function () {
        var words = input.value.toLowerCase().split(/\s+/).filter(Boolean), found = 0;
        cards.forEach(function (card) {
          var match = words.every(function (w) { return card.dataset.search.indexOf(w) !== -1; });
          card.hidden = !match;
          if (match) found++;
        });
        none.hidden = found > 0;
      });
    })();
  </script>

</body>
</html>
