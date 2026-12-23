<?= $this->extend('admin/layout/main') ?>
<?= $this->section('content') ?>

<?php
$s      = $settings;
$value  = static fn (string $f) => esc(old($f, $s[$f] ?? '', false));
$sent   = old('site_name') !== null;
$active = $sent ? (bool) old('sig_banner_active') : (bool) $s['sig_banner_active'];
?>

<h5 class="mb-1">Site Settings</h5>
<div class="text-muted small mb-3">Logo, website name, contact details in the top bar, and the banner above business profiles.</div>

<?php if (!$ready): ?>
  <div class="alert alert-warning">The database needs an update before these settings can be saved. Go to the <a href="<?= base_url('admin') ?>">Dashboard</a> and click <b>Update database</b>.</div>
<?php else: ?>
<form action="<?= base_url('admin/site-settings/update') ?>" method="post" enctype="multipart/form-data">
  <?= csrf_field() ?>

  <div class="card-box mb-4">
    <h6 class="mb-3">Logo and name</h6>
    <div class="row g-3">
      <div class="col-md-6">
        <label class="form-label" for="siteName">Website name *</label>
        <input type="text" id="siteName" name="site_name" class="form-control" maxlength="100" required value="<?= $value('site_name') ?>">
        <div class="form-text">Shown in browser tabs, and in the header when there is no logo.</div>
      </div>
      <div class="col-md-6">
        <label class="form-label" for="logo">Logo</label>
        <?php if (!empty($s['logo'])): ?>
          <div class="mb-2 p-2 border rounded bg-white d-inline-block"><img src="<?= esc(page_url($s['logo'])) ?>" alt="" style="height:60px;width:auto;"></div>
          <div class="form-check mb-2"><input class="form-check-input" type="checkbox" name="remove_logo" value="1" id="removeLogo"><label class="form-check-label" for="removeLogo">Remove the logo and show the website name instead</label></div>
        <?php endif; ?>
        <input type="file" id="logo" name="logo" class="form-control" accept="image/png,image/webp,image/jpeg">
        <div class="form-text">A wide logo works best, with a transparent background (PNG). It is shown 64 pixels tall.</div>
      </div>
    </div>
  </div>

  <div class="card-box mb-4">
    <h6 class="mb-3">Top bar</h6>
    <div class="row g-3">
      <div class="col-md-6">
        <label class="form-label" for="topEmail">Email</label>
        <input type="email" id="topEmail" name="top_email" class="form-control" maxlength="191" value="<?= $value('top_email') ?>">
      </div>
      <div class="col-md-6">
        <label class="form-label" for="topPhone">Phone number</label>
        <input type="text" id="topPhone" name="top_phone" class="form-control" maxlength="25" value="<?= $value('top_phone') ?>" placeholder="+91 98765 43210">
        <div class="form-text">Leave empty to hide. On phones, tapping it starts a call.</div>
      </div>
    </div>
  </div>

  <div class="card-box mb-4">
    <h6 class="mb-3">Banner above business profiles</h6>
    <div class="row g-3">
      <div class="col-12">
        <label class="form-label" for="sigText">Banner text</label>
        <input type="text" id="sigText" name="sig_banner_text" class="form-control" maxlength="255" value="<?= $value('sig_banner_text') ?>">
      </div>
      <div class="col-md-6">
        <label class="form-label" for="sigImage">Background photo</label>
        <?php if (!empty($s['sig_banner_image'])): ?><div class="mb-2"><img src="<?= esc(page_url($s['sig_banner_image'])) ?>" alt="" style="height:60px;width:auto;border-radius:6px;"></div><?php endif; ?>
        <input type="file" id="sigImage" name="sig_banner_image" class="form-control" accept="image/*">
        <div class="form-text">A wide photo, at least 1600 pixels across.</div>
      </div>
      <div class="col-md-6">
        <label class="form-label" for="sigOpacity">Photo strength: <span id="sigOpacityValue"><?= (int) old('sig_banner_opacity', $s['sig_banner_opacity']) ?></span>%</label>
        <input type="range" class="form-range" id="sigOpacity" name="sig_banner_opacity" min="5" max="100" step="5" value="<?= (int) old('sig_banner_opacity', $s['sig_banner_opacity']) ?>">
        <div class="form-text">Lower makes the photo fainter, so the text is easier to read.</div>
      </div>
      <div class="col-12">
        <div class="form-check"><input class="form-check-input" type="checkbox" name="sig_banner_active" value="1" id="sigActive" <?= $active ? 'checked' : '' ?>><label class="form-check-label" for="sigActive">Show the banner</label></div>
      </div>
    </div>
  </div>

  <button class="btn btn-primary">Save Settings</button>
</form>
<script>
  document.getElementById('sigOpacity').addEventListener('input', function (e) { document.getElementById('sigOpacityValue').textContent = e.target.value; });
</script>
<?php endif; ?>

<?= $this->endSection() ?>
