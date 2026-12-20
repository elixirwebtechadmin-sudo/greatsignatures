<?php // Shared footer partial. Expects $footer (tree from FooterMenuModel::getTree()),
     // $footerBrand (singleton from FooterBrandModel::getSingleton()),
     // $footerSocial (from FooterSocialModel::getActive()), $footerLegal (from FooterLegalModel::getActive()) ?>
<footer>

  <div class="footer-brand-row">
    <div class="footer-brand-left">
      <div class="logo-badge"><?= esc(mb_substr($footerBrand['name'] ?? 'B', 0, 1)) ?></div>
      <div>
        <div class="logo-text"><?= esc($footerBrand['name'] ?? '') ?> <span><?= esc($footerBrand['highlight'] ?? '') ?></span></div>
        <?php if (!empty($footerBrand['tagline'])): ?>
          <div class="footer-tagline"><?= esc($footerBrand['tagline']) ?></div>
        <?php endif; ?>
      </div>
    </div>

    <?php if (!empty($footerSocial)): ?>
    <div class="footer-social-row">
      <?php foreach ($footerSocial as $social): ?>
        <a class="icon-btn" href="<?= esc(page_url($social['link']), 'attr') ?>" title="<?= esc($social['label'] ?? '') ?>" target="_blank" rel="noopener">
          <?= esc($social['short'] ?? '•') ?>
        </a>
      <?php endforeach; ?>
    </div>
    <?php endif; ?>
  </div>

  <?php if (!empty($footerBrand['newsletter_text'])): ?>
  <div class="footer-divider-strip">
    <?= esc($footerBrand['newsletter_text']) ?>
  </div>
  <?php endif; ?>

  <?php if (!empty($footer)): ?>
  <div class="footer-links-wrap">
    <div class="footer-groups">
      <?php foreach ($footer as $group): ?>
        <div class="footer-group-card">
          <div class="footer-group-title"><?= esc($group['title'] ?? '') ?></div>
          <?php foreach ($group['items'] ?? [] as $item): ?>
            <a class="footer-dd-item" href="<?= esc(page_url($item['link']), 'attr') ?>">
              <span class="footer-dd-icon"><?= esc($item['icon'] ?: '•') ?></span>
              <?= esc($item['label']) ?>
            </a>
          <?php endforeach; ?>
        </div>
      <?php endforeach; ?>
    </div>
  </div>
  <?php endif; ?>

  <div class="footer-bottom-bar">
    <div class="footer-copyright">
      © <?= date('Y') ?> <b><?= esc(trim(($footerBrand['name'] ?? '') . ' ' . ($footerBrand['highlight'] ?? ''))) ?></b>
      <?php if (!empty($footerBrand['email'])): ?> · <?= esc($footerBrand['email']) ?><?php endif; ?>
    </div>
    <?php if (!empty($footerLegal)): ?>
    <div class="footer-legal-links">
      <?php foreach ($footerLegal as $legal): ?>
        <a href="<?= esc(page_url($legal['link']), 'attr') ?>"><?= esc($legal['label']) ?></a>
      <?php endforeach; ?>
    </div>
    <?php endif; ?>
  </div>

</footer>

<script>
  // Once the page is shown, ask the server to check the RSS feeds. If new items
  // were saved, put them on this page without a reload.
  window.addEventListener('load', function () {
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
  });
</script>
