<?php
// Shared page header. Expects $nav (tree from NavMenuModel::getTree())
// Logo, contact details and country tabs come from Admin > Site Settings and Admin > Country Tabs
$site  = \App\Libraries\SiteInfo::get();
$today = (new DateTime('now', new DateTimeZone('Asia/Kolkata')))->format('l, d F Y');
$phone = preg_replace('/[^\d+]/', '', (string) $site['top_phone']);
?>
<header class="navbar">
  <div class="head-in head-top">
    <div class="head-contact">
      <?php if ($site['top_email']): ?><a href="mailto:<?= esc($site['top_email'], 'attr') ?>"><span aria-hidden="true">✉</span> <?= esc($site['top_email']) ?></a><?php endif; ?>
      <?php if ($phone): ?><a href="tel:<?= esc($phone, 'attr') ?>"><span aria-hidden="true">☎</span> <?= esc($site['top_phone']) ?></a><?php endif; ?>
    </div>
    <div class="head-right">
      <span class="head-date"><?= esc($today) ?></span>
      <div id="google_translate_element" class="head-translate" aria-label="Choose a language"></div>
    </div>
  </div>

  <div class="head-in head-main">
    <a class="logo-link<?= $site['logo'] ? ' has-logo' : '' ?>" href="<?= base_url() ?>">
      <?php if ($site['logo']): ?>
        <img src="<?= esc(page_url($site['logo'])) ?>" alt="<?= esc($site['site_name'], 'attr') ?>">
      <?php else: ?>
        <span class="logo-badge" aria-hidden="true"><?= esc(mb_strtoupper(implode('', array_map(static fn ($w) => mb_substr($w, 0, 1), array_slice(preg_split('/\s+/', trim($site['site_name'])), 0, 2))))) ?></span>
        <span class="logo-text"><?= esc($site['site_name']) ?></span>
      <?php endif; ?>
    </a>
    <?php if ($nav): ?><button class="menu-btn" id="menuToggle" type="button" aria-label="Menu" aria-controls="navMenu" aria-expanded="false"><span></span><span></span><span></span></button><?php endif; ?>
  </div>

  <?php if ($regions = \App\Libraries\SiteInfo::regions()): ?>
  <div class="head-in region-row">
    <a class="home-link" href="<?= base_url() ?>" aria-label="Home"><img src="<?= base_url('assets/home/home-icon.png') ?>" alt="" width="30" height="30"></a>
    <nav class="region-tabs" aria-label="Countries and regions">
      <?php foreach ($regions as $r): ?>
        <?php $link = page_url($r['link'] ?? ''); $tag = $link === '#' ? 'span' : 'a'; ?>
        <<?= $tag ?> class="region-tab"<?= $tag === 'a' ? ' href="' . esc($link, 'attr') . '"' : '' ?> style="--tab:<?= esc($r['color'], 'attr') ?>;color:<?= \App\Libraries\SiteInfo::textColor($r['color']) ?>">
          <?php if (!empty($r['thumb'])): ?><img src="<?= esc(page_url($r['thumb'])) ?>" alt=""><?php endif; ?>
          <span><?= esc($r['name']) ?></span>
        </<?= $tag ?>>
      <?php endforeach; ?>
    </nav>
  </div>
  <?php endif; ?>

  <?php if ($nav): ?>
  <div class="sector-bar">
    <?= view('front/_nav', ['nav' => $nav]) ?>
  </div>
  <?php else: ?>
  <div class="sector-bar is-empty"></div>
  <?php endif; ?>
</header>
<script>
  // Language menu (Google Translate), like onlinenewsmedia.in
  function gsTranslateInit() {
    new google.translate.TranslateElement({
      pageLanguage: 'en',
      includedLanguages: 'en,hi,bn,ta,te,mr,gu,kn,ml,pa,ur,or,as,ar,fr,de,es,pt,ru,zh-CN,ja',
      layout: google.translate.TranslateElement.InlineLayout.SIMPLE,
      autoDisplay: false
    }, 'google_translate_element');
  }
</script>
<script src="https://translate.google.com/translate_a/element.js?cb=gsTranslateInit" defer></script>
<script>
  (function () {
    var menu = document.getElementById('navMenu'), button = document.getElementById('menuToggle');
    if (!menu || !button) return;
    var small = window.matchMedia('(max-width:1100px)');

    function setOpen(open) {
      menu.classList.toggle('open', open);
      button.setAttribute('aria-expanded', open);
    }
    button.addEventListener('click', function () { setOpen(!menu.classList.contains('open')); });
    document.addEventListener('keydown', function (e) { if (e.key === 'Escape') setOpen(false); });
    document.addEventListener('click', function (e) { if (!e.target.closest('.navbar')) setOpen(false); });

    // On small screens, tapping an item with a submenu opens the submenu
    menu.addEventListener('click', function (e) {
      var link = e.target.closest('.nav-item.has-children > a');
      if (!link || !small.matches) return;
      e.preventDefault();
      var item = link.parentElement;
      menu.querySelectorAll('.nav-item.open').forEach(function (other) { if (other !== item) other.classList.remove('open'); });
      item.classList.toggle('open');
    });
  })();
</script>
