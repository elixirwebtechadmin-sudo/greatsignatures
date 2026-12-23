<?php
// Short banner above business profiles, set in Admin > Site Settings
$site = \App\Libraries\SiteInfo::get();
if (!$site['sig_banner_active'] || trim((string) $site['sig_banner_text']) === '') {
    return;
}
?>
<section class="sig-banner">
  <?php if (!empty($site['sig_banner_image'])): ?><img class="sig-banner-bg" src="<?= esc(page_url($site['sig_banner_image'])) ?>" alt="" style="opacity:<?= max(5, min(100, (int) $site['sig_banner_opacity'])) / 100 ?>"><?php endif; ?>
  <p class="sig-banner-text"><?= esc($site['sig_banner_text']) ?></p>
</section>
