<?php // Shared footer partial. Expects $footer (tree from FooterMenuModel::getTree()),
     // $footerBrand (singleton from FooterBrandModel::getSingleton()),
     // $footerSocial (from FooterSocialModel::getActive()), $footerLegal (from FooterLegalModel::getActive())
     //
     // A link still set to "#" in the admin panel has no page yet, so it is shown without being clickable.
$href  = static fn ($link) => page_url($link) === '#' ? '' : ' href="' . esc(page_url($link), 'attr') . '"';
$email = $footerBrand['email'] ?? '';
$site  = preg_replace('~^www\.~', '', (string) parse_url(base_url(), PHP_URL_HOST));
$icons = ['facebook', 'instagram', 'youtube', 'twitter', 'linkedin'];
?>
<footer class="site-footer" id="siteFooter">

  <?php if (!empty($footer)): ?>
  <div class="footer-main">
    <?php foreach ($footer as $i => $group): ?>
      <div class="footer-group">
        <button class="footer-toggle" type="button" aria-controls="footerGroup<?= $i ?>"><?= esc($group['title'] ?? '') ?></button>
        <ul id="footerGroup<?= $i ?>">
          <?php foreach ($group['items'] ?? [] as $item): ?>
            <li><a<?= $href($item['link']) ?>><?= esc($item['label']) ?></a></li>
          <?php endforeach; ?>
        </ul>
      </div>
    <?php endforeach; ?>
  </div>
  <?php endif; ?>

  <div class="footer-red">
    <?php if ($email): ?><a href="mailto:<?= esc($email, 'attr') ?>"><?= esc($email) ?></a><span class="sep">|</span><?php endif; ?>
    <a class="footer-web" href="<?= base_url() ?>"><?= esc($site) ?></a>
    <?php if (!empty($footerSocial)): ?>
    <div class="footer-social">
      <?php foreach ($footerSocial as $social): ?>
        <?php $icon = strtolower(preg_replace('/\W/', '', (string) $social['label'])); ?>
        <?php if (!in_array($icon, $icons, true)) continue; ?>
        <?php $link = $href($social['link']); ?>
        <<?= $link ? 'a' : 'span' ?><?= $link ?><?= $link ? ' target="_blank" rel="noopener"' : '' ?> title="<?= esc($social['label'], 'attr') ?>"><img src="<?= base_url('assets/home/social-' . $icon . '.png') ?>" alt="<?= esc($social['label'], 'attr') ?>"></<?= $link ? 'a' : 'span' ?>>
      <?php endforeach; ?>
    </div>
    <?php endif; ?>
  </div>

  <div class="footer-bottom">
    <div class="footer-bottom-in">
      <?php $copyright = trim((string) ($footerBrand['copyright'] ?? '')); ?>
      <span><?= $copyright !== '' ? esc(str_ireplace('{year}', date('Y'), $copyright)) : '© ' . date('Y') . ' ' . esc(trim(($footerBrand['name'] ?? '') . ' ' . ($footerBrand['highlight'] ?? ''))) ?></span>
      <nav aria-label="Legal">
        <?php foreach ($footerLegal ?? [] as $legal): ?>
          <a<?= $href($legal['link']) ?>><?= esc($legal['label']) ?></a>
        <?php endforeach; ?>
        <a href="#" id="backToTop">Back to top ↑</a>
      </nav>
    </div>
  </div>

</footer>

<script>
  // Phones: footer sections open and close on tap. Larger screens show them all.
  (function () {
    var footer = document.getElementById('siteFooter');
    var phone  = window.matchMedia('(max-width:700px)');
    var toggles = footer.querySelectorAll('.footer-toggle');
    footer.classList.add('js-footer');

    function sync() {
      toggles.forEach(function (t) {
        t.disabled = !phone.matches;
        if (phone.matches) t.setAttribute('aria-expanded', t.parentElement.classList.contains('open'));
        else t.removeAttribute('aria-expanded');
      });
    }
    toggles.forEach(function (t) {
      t.addEventListener('click', function () { t.parentElement.classList.toggle('open'); sync(); });
    });
    phone.addEventListener('change', sync);
    sync();

    document.getElementById('backToTop').addEventListener('click', function (e) {
      e.preventDefault();
      window.scrollTo({ top: 0, behavior: 'smooth' });
    });
  })();
</script>

<script>
  // Once the page is shown, and again every 2 minutes while it stays open, ask the
  // server to check the RSS feeds. If new items were saved, put them on this page
  // without a reload.
  function gsCheckNews() {
    if (document.hidden) return; // not while the tab is in the background
    fetch('<?= parse_url(base_url('news/import'), PHP_URL_PATH) ?>', { cache: 'no-store' })
      .then(function (r) { return r.json(); })
      .then(function (result) {
        if (!result.inserted || !document.querySelector('[data-live]')) return;
        return fetch(location.href, { cache: 'no-store' })
          .then(function (r) { return r.text(); })
          .then(function (html) {
            var fresh = new DOMParser().parseFromString(html, 'text/html');
            document.querySelectorAll('[data-live]').forEach(function (el) {
              var updated = fresh.querySelector('[data-live="' + el.dataset.live + '"]');
              if (updated) el.innerHTML = updated.innerHTML;
            });
          });
      })
      .catch(function () {});
  }
  window.addEventListener('load', function () {
    gsCheckNews();
    setInterval(gsCheckNews, 120000);
  });
</script>
