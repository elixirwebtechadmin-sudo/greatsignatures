<?php
$e     = $entrepreneur;
$image = static fn ($path) => page_url($path);

// Buttons only for details that really work as a link
$phoneDigits = preg_replace('/[^\d+]/', '', (string) $e['phone']);
$phoneLink   = preg_match('/^\+?\d{6,15}$/', $phoneDigits) ? 'tel:' . $phoneDigits : null;
$smsLink     = $phoneLink ? 'sms:' . $phoneDigits : null;
$emailLink   = filter_var($e['email'], FILTER_VALIDATE_EMAIL) ? 'mailto:' . $e['email'] : null;
$companySite = \App\Libraries\ProfileSections::url($e['company_website'] ?? '');
$ownSite     = \App\Libraries\ProfileSections::url($e['personal_website'] ?? '');
$siteLink    = $ownSite ?? $companySite;

$dob = !empty($e['dob']) && strtotime($e['dob']) ? date('j F Y', strtotime($e['dob'])) : '';
$personFacts = array_filter([
    'Education'     => $e['education'],
    'Date of Birth' => $dob,
    'Location'      => $e['address'],
    'Website'       => $ownSite ? \App\Libraries\ProfileSections::shortUrl($ownSite) : '',
]);
$companyFacts = array_filter([
    'Company'      => $e['company_name'],
    'Industry'     => $e['company_industry'],
    'Founded'      => $e['company_founded'],
    'Headquarters' => $e['company_hq'],
    'Website'      => $companySite ? \App\Libraries\ProfileSections::shortUrl($companySite) : '',
]);
$contactFacts = array_filter([
    'Phone'   => $e['phone'],
    'Email'   => $e['email'],
    'Address' => $e['address'],
]);
$socials = [];
foreach (\App\Libraries\ProfileSections::SOCIAL as $field => $label) {
    if ($link = \App\Libraries\ProfileSections::url($e[$field] ?? '')) {
        $socials[$label] = $link;
    }
}

// Each section shows when it is switched on and has something in it
$hidden = \App\Libraries\ProfileSections::hidden($e);
$has = [
    'bio'             => trim((string) $e['description']) !== '',
    'achievements'    => (bool) $e['achievements'],
    'awards'          => (bool) $e['awards'],
    'company'         => (bool) $companyFacts,
    'contact'         => (bool) $contactFacts,
    'enquiry'         => true,
    'family'          => $e['family'] || trim((string) ($e['family_note'] ?? '')) !== '',
    'gallery'         => (bool) $e['gallery'],
    'great_signature' => trim((string) ($e['great_signature'] ?? '')) !== '',
    'message'         => trim((string) ($e['message'] ?? '')) !== '',
    'moments'         => (bool) $e['moments'],
    'social'          => (bool) $socials,
    'website'         => (bool) $siteLink,
];
$show = static fn (string $key) => $has[$key] && !in_array($key, $hidden, true);

$sent  = session()->getFlashdata('enquiry_sent');
$error = session()->getFlashdata('enquiry_error');
$old   = static fn (string $kind, string $field) => ($error['kind'] ?? '') === $kind ? esc((string) old($field), 'attr') : '';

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
  .p-signature { display:inline-block; max-width:100%; margin-top:12px; padding:0 26px 0 12px; font:400 clamp(40px, 4.6vw, 58px)/1.1 'Herr Von Muellerhoff', 'Playfair Display', cursive; color:var(--navy); border-bottom:2px solid var(--red); overflow-wrap:break-word; }
  .p-signature img { display:block; max-height:84px; max-width:min(300px, 100%); width:auto; margin:4px 0 6px; }
  .p-bio { font-size:18px; line-height:1.8; color:#33384d; max-width:40em; }
  .p-quote + .p-bio { margin-top:46px; }
  .p-bio p + p { margin-top:18px; }

  .p-section { margin-top:64px; }
  .p-section > h2 { font-size:clamp(26px, 3.2vw, 34px); line-height:1.2; margin-bottom:22px; font-weight:800; }
  .p-section > h2::after { content:""; display:block; width:56px; height:4px; background:var(--gold); margin-top:10px; }
  .p-facts h2 { font-weight:800; }

  .p-dl { display:grid; grid-template-columns:repeat(auto-fit, minmax(220px, 1fr)); gap:0 36px; border-top:2px solid var(--navy); }
  .p-dl > div { padding:14px 0; border-bottom:1px solid var(--line); }
  .p-dl dt { font-size:13.5px; color:var(--gray-text); margin-bottom:3px; }
  .p-dl dd { font-size:17px; font-weight:600; color:var(--navy); overflow-wrap:anywhere; }
  .p-dl dd a { text-decoration:underline; text-underline-offset:3px; }

  /* Forms */
  .p-form { display:grid; grid-template-columns:repeat(2, minmax(0,1fr)); gap:16px 18px; }
  .p-form label { display:block; font-size:14px; font-weight:600; color:var(--navy); margin-bottom:6px; }
  .p-form label i { color:var(--red-dark); font-style:normal; }
  .p-form input, .p-form textarea { width:100%; font:400 16px/1.4 'Inter', Arial, sans-serif; padding:12px 14px; border:1px solid #b8bfd3; border-radius:4px; background:#fff; color:#22263a; }
  .p-form input:focus, .p-form textarea:focus { outline:3px solid rgba(21,70,200,.25); border-color:#1546c8; }
  .p-form .is-wide { grid-column:1 / -1; }
  .p-form textarea { min-height:110px; resize:vertical; }
  .p-hp { position:absolute; left:-9999px; width:1px; height:1px; overflow:hidden; }
  .p-send { justify-self:start; font:700 16px/1 'Inter', Arial, sans-serif; padding:15px 34px; border:0; border-radius:4px; background:#1e9e3e; color:#fff; cursor:pointer; }
  .p-send:hover { background:#17812f; }
  .p-note { grid-column:1 / -1; padding:14px 16px; border-radius:4px; font-size:16px; line-height:1.5; }
  .p-note.is-ok { background:#e5f6e9; border:1px solid #1e9e3e; color:#0f5323; }
  .p-note.is-bad { background:#fdeaea; border:1px solid #c81212; color:#7a0b0b; }

  /* Family: photos in a frame */
  .p-family-note { font-size:17px; line-height:1.75; color:#33384d; max-width:40em; margin-bottom:26px; }
  .p-family { gap:30px 34px; }
  .p-family li { flex-direction:column; align-items:center; text-align:center; width:150px; gap:12px; }
  .p-family img, .p-family .p-noimg { width:132px; height:132px; border:6px solid #fff; outline:2px solid var(--gold); box-shadow:0 6px 18px rgba(11,20,64,.18); }
  .p-family.is-square img, .p-family.is-square .p-noimg { border-radius:4px; }

  /* Big statements */
  .p-statement { background:var(--bg-soft); border-left:6px solid var(--gold); padding:26px 30px; font:600 clamp(19px, 2vw, 23px)/1.6 'Playfair Display', Georgia, serif; color:var(--navy); }
  .p-statement p + p { margin-top:14px; }

  /* Moments of life in a golden frame */
  .p-moments .p-photo { padding:8px; background:linear-gradient(135deg, #b8860b, #f7d774 30%, #c99a1d 55%, #fff1a8 75%, #a67c00); box-shadow:0 8px 22px rgba(120,86,0,.28); }
  .p-moments .p-photo img { border:2px solid #fff6cf; }

  /* Social and website */
  .p-social { display:flex; flex-wrap:wrap; gap:12px; }
  .p-social a { display:inline-flex; align-items:center; gap:10px; padding:13px 20px; border-radius:4px; font-weight:700; font-size:16px; color:#fff; }
  .p-social a:hover { filter:brightness(1.12); }
  .p-social svg { width:20px; height:20px; fill:currentColor; }
  .s-facebook { background:#1877f2; } .s-instagram { background:#c13584; } .s-threads, .s-x { background:#000; } .s-youtube { background:#e00000; }
  .p-website { display:block; background:#1546c8; color:#fff; text-align:center; padding:26px 20px; border-radius:4px; font:700 clamp(22px, 3vw, 32px)/1.2 'Inter', Arial, sans-serif; overflow-wrap:anywhere; }
  .p-website:hover { background:#0f39a6; }

  /* Ways to get in touch, at the end */
  .p-contact-row { display:grid; grid-template-columns:repeat(auto-fit, minmax(140px, 1fr)); gap:10px; margin-top:64px; }
  .p-contact-row a, .p-contact-row button { display:flex; align-items:center; justify-content:center; gap:8px; min-height:58px; padding:12px; border:0; border-radius:4px; background:#1546c8; color:#fff; font:700 17px/1.2 'Inter', Arial, sans-serif; cursor:pointer; text-align:center; }
  .p-contact-row a:hover, .p-contact-row button:hover { background:#0f39a6; }

  /* Suggest a profile */
  .p-suggest { background:var(--navy); color:#fff; padding:56px 0 64px; }
  .p-suggest-in { max-width:980px; margin:0 auto; padding:0 var(--side); }
  .p-suggest h2 { color:#fff; font-size:clamp(28px, 3.6vw, 42px); line-height:1.2; font-weight:800; }
  .p-suggest-lead { font-size:19px; line-height:1.55; color:#d5dbf3; margin:12px 0 4px; }
  .p-suggest-pay { display:inline-block; margin:10px 0 30px; background:var(--gold); color:var(--navy); font-weight:800; font-size:18px; padding:8px 16px; border-radius:4px; }
  .p-suggest .p-form label { color:#fff; }
  .p-suggest .p-form label i { color:#ffb3b3; }
  .p-suggest .p-form input, .p-suggest .p-form textarea { border-color:#fff; }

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
    .p-form { grid-template-columns:minmax(0,1fr); }
    .p-family li { width:calc(50% - 17px); }
    .p-contact-row { grid-template-columns:repeat(2, minmax(0,1fr)); }
    .p-contact-row > :last-child:nth-child(odd) { grid-column:1 / -1; }
    .p-statement { padding:20px; }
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
        </div>
      </div>
    </section>

    <div class="p-grid p-body">
      <aside class="p-facts" aria-label="Personal details">
        <?php if ($personFacts): ?>
        <h2>Personal details</h2>
        <dl>
          <?php foreach ($personFacts as $label => $value): ?>
          <div><dt><?= $label ?></dt><dd><?php if ($label === 'Website'): ?><a href="<?= esc($ownSite) ?>" target="_blank" rel="noopener"><?= esc($value) ?></a><?php else: ?><?= esc($value) ?><?php endif; ?></dd></div>
          <?php endforeach; ?>
        </dl>
        <?php endif; ?>
      </aside>

      <div class="p-intro">
        <?php if ($e['motto'] || !empty($e['signature_image'])): ?>
        <figure class="p-quote">
          <?php if ($e['motto']): ?><blockquote>“<?= esc(trim($e['motto'], " \"“”")) ?>”</blockquote><?php endif; ?>
          <figcaption class="p-signature">
            <?php if (!empty($e['signature_image'])): ?><img src="<?= esc($image($e['signature_image'])) ?>" alt="Signature of <?= esc($e['name'], 'attr') ?>"><?php else: ?><?= esc($e['name']) ?><?php endif; ?>
          </figcaption>
        </figure>
        <?php endif; ?>
      </div>

      <div class="p-rest">
        <?php if ($show('bio')): ?>
        <section class="p-section">
          <h2>Bio</h2>
          <div class="p-bio"><?= \App\Libraries\TextFormat::toHtml($e['description']) ?></div>
        </section>
        <?php endif; ?>

        <?php if ($show('achievements')): ?>
        <section class="p-section">
          <h2>Achievements</h2>
          <ul class="p-achievements">
            <?php foreach ($e['achievements'] as $a): ?>
            <li><span class="p-mark"><?= esc($a['badge_label'] ?: '★') ?></span><div><h3><?= esc($a['title']) ?></h3><?php if ($a['description']): ?><p><?= esc($a['description']) ?></p><?php endif; ?></div></li>
            <?php endforeach; ?>
          </ul>
        </section>
        <?php endif; ?>

        <?php if ($show('awards')): ?>
        <section class="p-section">
          <h2>Awards and Recognitions</h2>
          <ul class="p-awards">
            <?php foreach ($e['awards'] as $a): ?>
            <li><span class="p-award-icon" aria-hidden="true"><?= esc($a['icon'] ?: '🏆') ?></span><div><h3><?= esc($a['name']) ?></h3><?php if ($a['organization']): ?><p><?= esc($a['organization']) ?></p><?php endif; ?></div></li>
            <?php endforeach; ?>
          </ul>
        </section>
        <?php endif; ?>

        <?php if ($show('company')): ?>
        <section class="p-section">
          <h2>Company Details</h2>
          <dl class="p-dl">
            <?php foreach ($companyFacts as $label => $value): ?>
            <div><dt><?= $label ?></dt><dd><?php if ($label === 'Website'): ?><a href="<?= esc($companySite) ?>" target="_blank" rel="noopener"><?= esc($value) ?></a><?php else: ?><?= esc($value) ?><?php endif; ?></dd></div>
            <?php endforeach; ?>
          </dl>
        </section>
        <?php endif; ?>

        <?php if ($show('contact')): ?>
        <section class="p-section">
          <h2>Contact</h2>
          <dl class="p-dl">
            <?php foreach ($contactFacts as $label => $value): ?>
            <?php $link = ['Phone' => $phoneLink, 'Email' => $emailLink][$label] ?? null; ?>
            <div><dt><?= $label ?></dt><dd><?php if ($link): ?><a href="<?= esc($link) ?>"><?= esc($value) ?></a><?php else: ?><?= esc($value) ?><?php endif; ?></dd></div>
            <?php endforeach; ?>
          </dl>
        </section>
        <?php endif; ?>

        <?php if ($show('enquiry')): ?>
        <section class="p-section" id="enquiry">
          <h2>Enquiry: Business</h2>
          <form class="p-form" action="<?= base_url('enquiry') ?>" method="post">
            <?= csrf_field() ?>
            <input type="hidden" name="kind" value="business">
            <input type="hidden" name="profile" value="<?= (int) $e['id'] ?>">
            <div class="p-hp" aria-hidden="true"><label>Leave empty <input type="text" name="website_url" tabindex="-1" autocomplete="off"></label></div>
            <?php if ($sent === 'business'): ?><p class="p-note is-ok" role="status">Thank you. Your enquiry has been sent. We will get back to you soon.</p><?php endif; ?>
            <?php if (($error['kind'] ?? '') === 'business'): ?><p class="p-note is-bad" role="alert"><?= esc($error['text']) ?></p><?php endif; ?>
            <div><label for="eqName">Name <i>*</i></label><input id="eqName" name="name" required maxlength="120" autocomplete="name" value="<?= $old('business', 'name') ?>"></div>
            <div><label for="eqMobile">Mobile <i>*</i></label><input id="eqMobile" name="mobile" type="tel" required maxlength="30" autocomplete="tel" value="<?= $old('business', 'mobile') ?>"></div>
            <div class="is-wide"><label for="eqEmail">Email</label><input id="eqEmail" name="email" type="email" maxlength="191" autocomplete="email" value="<?= $old('business', 'email') ?>"></div>
            <div class="is-wide"><label for="eqMsg">Message</label><textarea id="eqMsg" name="message" maxlength="3000"><?= ($error['kind'] ?? '') === 'business' ? esc((string) old('message')) : '' ?></textarea></div>
            <button class="p-send" type="submit">Send</button>
          </form>
        </section>
        <?php endif; ?>

        <?php if ($show('family')): ?>
        <section class="p-section">
          <h2>Family</h2>
          <?php if (trim((string) ($e['family_note'] ?? '')) !== ''): ?><div class="p-family-note"><?= \App\Libraries\TextFormat::toHtml($e['family_note']) ?></div><?php endif; ?>
          <?php if ($e['family']): ?>
          <ul class="p-family <?= ($e['family_shape'] ?? 'round') === 'square' ? 'is-square' : '' ?>">
            <?php foreach ($e['family'] as $f): ?>
            <li>
              <?php if ($f['photo']): ?><img src="<?= esc($image($f['photo'])) ?>" alt="" loading="lazy"><?php else: ?><span class="p-noimg" aria-hidden="true"><?= esc(mb_substr($f['name'], 0, 1)) ?></span><?php endif; ?>
              <div><b><?= esc($f['name']) ?></b><span><?= esc($f['relation']) ?></span></div>
            </li>
            <?php endforeach; ?>
          </ul>
          <?php endif; ?>
        </section>
        <?php endif; ?>

        <?php if ($show('gallery')): ?>
        <?php
          // Fill whole rows whatever the number of photos
          $count  = count($e['gallery']);
          $layout = [0 => 'is-threes', 1 => '', 2 => 'is-even'][$count % 3];
        ?>
        <section class="p-section">
          <h2>Gallery</h2>
          <div class="p-gallery <?= $layout ?>">
            <?php foreach ($e['gallery'] as $i => $g): ?>
            <button class="p-photo" type="button" aria-label="Open photo <?= $i + 1 ?> of <?= $count ?>"><img src="<?= esc($image($g['image'])) ?>" alt="" loading="lazy"></button>
            <?php endforeach; ?>
          </div>
        </section>
        <?php endif; ?>

        <?php foreach (['great_signature' => 'Great Signature for the World', 'message' => 'Message'] as $key => $heading): ?>
        <?php if ($show($key)): ?>
        <section class="p-section">
          <h2><?= $heading ?></h2>
          <div class="p-statement"><?= \App\Libraries\TextFormat::toHtml($e[$key]) ?></div>
        </section>
        <?php endif; ?>
        <?php endforeach; ?>

        <?php if ($show('moments')): ?>
        <section class="p-section">
          <h2>Moments of Life</h2>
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

        <?php if ($show('social')): ?>
        <?php
          $icons = [
              'Facebook'  => 'M14 8h3V4h-3c-2.8 0-5 2.2-5 5v2H6v4h3v9h4v-9h3l1-4h-4V9c0-.6.4-1 1-1z',
              'Instagram' => 'M12 7a5 5 0 1 0 0 10 5 5 0 0 0 0-10zm0 8a3 3 0 1 1 0-6 3 3 0 0 1 0 6zm5.5-9.6a1.2 1.2 0 1 0 0 2.4 1.2 1.2 0 0 0 0-2.4zM16 2H8a6 6 0 0 0-6 6v8a6 6 0 0 0 6 6h8a6 6 0 0 0 6-6V8a6 6 0 0 0-6-6zm4 14a4 4 0 0 1-4 4H8a4 4 0 0 1-4-4V8a4 4 0 0 1 4-4h8a4 4 0 0 1 4 4z',
              'Threads'   => 'M16.7 11.2c-.1 0-.2-.1-.3-.1-.2-3-1.8-4.7-4.6-4.7-1.7 0-3.1.7-3.9 2l1.5 1c.6-.9 1.6-1.1 2.4-1.1 1 0 1.7.3 2.1.9.3.4.5 1 .6 1.7-.9-.2-1.8-.2-2.8-.1-2.8.2-4.6 1.8-4.5 4.1.1 1.2.7 2.2 1.7 2.8.9.6 2 .8 3.1.8 1.5-.1 2.7-.7 3.5-1.7.6-.8 1-1.8 1.2-3 .7.4 1.2 1 1.5 1.7.5 1.2.5 3.2-1.1 4.8-1.4 1.4-3.1 2-5.6 2-2.8 0-4.9-.9-6.3-2.7C5.9 17.9 5.2 15.3 5.2 12s.7-5.9 2-7.6C8.6 2.6 10.7 1.7 13.5 1.7c2.8 0 5 .9 6.4 2.7.7.9 1.2 2 1.6 3.2l1.8-.5c-.4-1.6-1.1-2.9-2-4C19.4 1 16.8 0 13.5 0 10.1 0 7.6 1.1 5.9 3.3 4.2 5.4 3.4 8.3 3.4 12s.8 6.6 2.5 8.7C7.6 22.9 10.1 24 13.5 24c3 0 5.1-.8 6.9-2.6 2.3-2.3 2.3-5.2 1.5-7-.5-1.3-1.6-2.4-3.1-3.1zm-5.1 4.9c-1.2.1-2.5-.5-2.6-1.6 0-.8.6-1.8 2.8-1.9h.7c.8 0 1.6.1 2.3.2-.3 2.9-1.7 3.3-3.2 3.3z',
              'X'         => 'M18.2 2h3.4l-7.4 8.5L23 22h-6.8l-5.3-7-6.1 7H1.4l7.9-9.1L1 2h7l4.8 6.4L18.2 2zm-1.2 18h1.9L7.1 3.9H5.1L17 20z',
              'YouTube'   => 'M23.5 6.2a3 3 0 0 0-2.1-2.1C19.5 3.6 12 3.6 12 3.6s-7.5 0-9.4.5A3 3 0 0 0 .5 6.2 31 31 0 0 0 0 12a31 31 0 0 0 .5 5.8 3 3 0 0 0 2.1 2.1c1.9.5 9.4.5 9.4.5s7.5 0 9.4-.5a3 3 0 0 0 2.1-2.1A31 31 0 0 0 24 12a31 31 0 0 0-.5-5.8zM9.6 15.6V8.4l6.3 3.6-6.3 3.6z',
          ];
        ?>
        <section class="p-section">
          <h2>Social Media Pages</h2>
          <div class="p-social">
            <?php foreach ($socials as $label => $link): ?>
            <a class="s-<?= strtolower($label) ?>" href="<?= esc($link) ?>" target="_blank" rel="noopener"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="<?= $icons[$label] ?>"/></svg><?= $label ?></a>
            <?php endforeach; ?>
          </div>
        </section>
        <?php endif; ?>

        <?php if ($show('website')): ?>
        <section class="p-section">
          <h2>Website</h2>
          <a class="p-website" href="<?= esc($siteLink) ?>" target="_blank" rel="noopener"><?= esc(\App\Libraries\ProfileSections::shortUrl($siteLink)) ?></a>
        </section>
        <?php endif; ?>

        <div class="p-contact-row">
          <?php if ($phoneLink): ?><a href="<?= esc($phoneLink) ?>">Call</a><a href="<?= esc($smsLink) ?>">SMS</a><?php endif; ?>
          <?php if ($emailLink): ?><a href="<?= esc($emailLink) ?>">Email</a><?php endif; ?>
          <?php if ($siteLink): ?><a href="<?= esc($siteLink) ?>" target="_blank" rel="noopener">Visit Website</a><?php endif; ?>
          <button type="button" id="shareProfile">Share Profile</button>
        </div>
      </div>
    </div>

    <section class="p-suggest" id="suggest">
      <div class="p-suggest-in">
        <h2>Do you think someone you know is eligible to appear on this platform?</h2>
        <p class="p-suggest-lead">Tell us about them. Our team will get in touch.</p>
        <span class="p-suggest-pay">Suggest a Profile, Get Paid</span>
        <form class="p-form" action="<?= base_url('enquiry') ?>" method="post">
          <?= csrf_field() ?>
          <input type="hidden" name="kind" value="suggest">
          <input type="hidden" name="profile" value="<?= (int) $e['id'] ?>">
          <div class="p-hp" aria-hidden="true"><label>Leave empty <input type="text" name="website_url" tabindex="-1" autocomplete="off"></label></div>
          <?php if ($sent === 'suggest'): ?><p class="p-note is-ok" role="status">Thank you for your suggestion. We have received it and will contact you soon.</p><?php endif; ?>
          <?php if (($error['kind'] ?? '') === 'suggest'): ?><p class="p-note is-bad" role="alert"><?= esc($error['text']) ?></p><?php endif; ?>
          <div><label for="sgName">Your Name <i>*</i></label><input id="sgName" name="name" required maxlength="120" autocomplete="name" value="<?= $old('suggest', 'name') ?>"></div>
          <div><label for="sgMobile">Your Mobile <i>*</i></label><input id="sgMobile" name="mobile" type="tel" required maxlength="30" autocomplete="tel" value="<?= $old('suggest', 'mobile') ?>"></div>
          <div class="is-wide"><label for="sgEmail">Your Email</label><input id="sgEmail" name="email" type="email" maxlength="191" autocomplete="email" value="<?= $old('suggest', 'email') ?>"></div>
          <div><label for="sgPName">Suggesting Person Name</label><input id="sgPName" name="suggest_name" maxlength="120" value="<?= $old('suggest', 'suggest_name') ?>"></div>
          <div><label for="sgPMobile">Suggesting Person Mobile Number <i>*</i></label><input id="sgPMobile" name="suggest_mobile" type="tel" required maxlength="30" value="<?= $old('suggest', 'suggest_mobile') ?>"></div>
          <div><label for="sgPEmail">Suggesting Person Email</label><input id="sgPEmail" name="suggest_email" type="email" maxlength="191" value="<?= $old('suggest', 'suggest_email') ?>"></div>
          <div><label for="sgCompany">Company</label><input id="sgCompany" name="company" maxlength="191" value="<?= $old('suggest', 'company') ?>"></div>
          <div class="is-wide"><label for="sgRemark">Remark</label><textarea id="sgRemark" name="message" maxlength="3000"><?= ($error['kind'] ?? '') === 'suggest' ? esc((string) old('message')) : '' ?></textarea></div>
          <button class="p-send" type="submit">Send</button>
        </form>
      </div>
    </section>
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
        function say(text) { share.textContent = text; setTimeout(function () { share.textContent = 'Share Profile'; }, 2500); }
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
