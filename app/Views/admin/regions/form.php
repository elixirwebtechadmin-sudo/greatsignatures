<?= $this->extend('admin/layout/main') ?>
<?= $this->section('content') ?>

<?php
$isEdit = !empty($region);
$action = $isEdit ? '/admin/regions/' . $region['id'] . '/update' : '/admin/regions/store';
$value  = static fn (string $f, $d = '') => esc(old($f, $region[$f] ?? $d, false));
$active = old('name') !== null ? (bool) old('is_active') : (!$isEdit || $region['is_active']);
?>

<h5 class="mb-3"><?= $isEdit ? 'Edit' : 'Add' ?> Country Tab</h5>

<form action="<?= base_url($action) ?>" method="post" enctype="multipart/form-data">
  <?= csrf_field() ?>
  <div class="card-box">
    <div class="row g-3">
      <div class="col-md-6">
        <label class="form-label" for="name">Name *</label>
        <input type="text" id="name" name="name" class="form-control" maxlength="60" required value="<?= $value('name') ?>" placeholder="e.g. India">
      </div>
      <div class="col-md-6">
        <label class="form-label" for="link">Link</label>
        <input type="text" id="link" name="link" class="form-control" maxlength="500" value="<?= $value('link') ?>" placeholder="/news/world or https://...">
        <div class="form-text">Where the tab goes. Leave empty if it should not be clickable yet.</div>
      </div>
      <div class="col-md-3">
        <label class="form-label" for="color">Colour *</label>
        <input type="color" id="color" name="color" class="form-control form-control-color w-100" value="<?= $value('color', '#0b1440') ?>">
      </div>
      <div class="col-md-3">
        <label class="form-label" for="sort">Order</label>
        <input type="number" id="sort" name="sort_order" class="form-control" value="<?= $value('sort_order', '0') ?>">
        <div class="form-text">Smaller numbers come first.</div>
      </div>
      <div class="col-md-6">
        <label class="form-label" for="thumb">Small photo</label>
        <?php if (!empty($region['thumb'])): ?><div class="mb-2"><img src="<?= esc(page_url($region['thumb'])) ?>" alt="" style="width:44px;height:44px;object-fit:cover;"></div><?php endif; ?>
        <input type="file" id="thumb" name="thumb" class="form-control" accept="image/*">
        <div class="form-text">A square photo, such as a landmark of the country.</div>
      </div>
      <div class="col-12">
        <div class="form-check"><input class="form-check-input" type="checkbox" name="is_active" value="1" id="isActive" <?= $active ? 'checked' : '' ?>><label class="form-check-label" for="isActive">Visible on the website</label></div>
      </div>
    </div>
  </div>
  <div class="mt-3">
    <button class="btn btn-primary">Save Tab</button>
    <a href="<?= base_url('admin/regions') ?>" class="btn btn-outline-secondary">Cancel</a>
  </div>
</form>

<?= $this->endSection() ?>
