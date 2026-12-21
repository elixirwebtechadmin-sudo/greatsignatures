<?php
// Shared page header. Expects $nav (tree from NavMenuModel::getTree())
$regions = [
    'africa' => 'Africa', 'antarctica' => 'Antarctica', 'asia' => 'Asia', 'australia' => 'Australia',
    'europe' => 'Europe', 'north-america' => 'North America', 'south-america' => 'South America',
];
// A region tab links where the footer's Regions item of the same name links, once one is set
$regionLinks = [];
foreach ((new \App\Models\FooterMenuModel())->getTree() as $group) {
    foreach ($group['items'] ?? [] as $item) {
        $regionLinks[strtolower($item['label'])] = page_url($item['link']);
    }
}
$today = (new DateTime('now', new DateTimeZone('Asia/Kolkata')))->format('l, d F Y');
?>
<header class="navbar">
  <div class="head-in head-top"><span><?= esc($today) ?></span></div>

  <div class="head-in head-main">
    <a class="logo-link" href="<?= base_url() ?>">
      <span class="logo-badge" aria-hidden="true">GS</span>
      <span class="logo-text">Great Signatures</span>
    </a>
    <button class="menu-btn" id="menuToggle" type="button" aria-label="Menu" aria-controls="navMenu" aria-expanded="false"><span></span><span></span><span></span></button>
  </div>

  <div class="head-in region-row">
    <a class="home-link" href="<?= base_url() ?>" aria-label="Home"><img src="<?= base_url('assets/home/home-icon.png') ?>" alt="" width="30" height="30"></a>
    <nav class="region-tabs" aria-label="Regions">
      <?php foreach ($regions as $key => $label): ?>
        <?php $link = $regionLinks[strtolower($label)] ?? '#'; $tag = $link === '#' ? 'span' : 'a'; ?>
        <<?= $tag ?> class="region-tab<?= $key === 'europe' ? ' is-light' : '' ?>"<?= $tag === 'a' ? ' href="' . esc($link, 'attr') . '"' : '' ?> style="background-image:url('<?= base_url('assets/home/region-' . $key . '.png') ?>')"><span><?= esc($label) ?></span></<?= $tag ?>>
      <?php endforeach; ?>
    </nav>
  </div>

  <div class="sector-bar">
    <?= view('front/_nav', ['nav' => $nav]) ?>
  </div>
</header>
<script>
  (function () {
    var menu = document.getElementById('navMenu'), button = document.getElementById('menuToggle');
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
