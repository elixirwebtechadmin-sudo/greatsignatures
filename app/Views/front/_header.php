<?php // Shared page header. Expects $nav (tree from NavMenuModel::getTree()) ?>
<header class="navbar">
  <a class="logo-link" href="<?= base_url() ?>">
    <span class="logo-badge" aria-hidden="true">GS</span>
    <span class="logo-text">Great <span>Signatures</span></span>
  </a>
  <?= view('front/_nav', ['nav' => $nav]) ?>
  <button class="menu-btn" id="menuToggle" type="button" aria-label="Menu" aria-controls="navMenu" aria-expanded="false"><span></span><span></span><span></span></button>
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
