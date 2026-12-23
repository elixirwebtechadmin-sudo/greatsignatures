<?= $this->extend('admin/layout/main') ?>
<?= $this->section('content') ?>

<?php
$isEdit = !empty($banner);
$action = $isEdit ? '/admin/banners/' . $banner['id'] . '/update' : '/admin/banners/store';
$imgUrl = $isEdit && $banner['image'] ? (strpos($banner['image'],'http')===0 ? $banner['image'] : base_url($banner['image'])) : null;
?>

<h5 class="mb-3"><?= $isEdit ? 'Edit' : 'Add' ?> Banner</h5>

<form action="<?= base_url($action) ?>" method="post" enctype="multipart/form-data">
  <?= csrf_field() ?>
  <div class="card-box">
    <div class="row g-3">
      <div class="col-md-6">
        <label class="form-label">Banner Slot (position on homepage)</label>
        <select name="slot" class="form-select" required>
          <option value="">-- choose --</option>
          <?php foreach ($slots as $key => $label): ?>
            <option value="<?= esc($key) ?>" <?= (($banner['slot'] ?? '') === $key) ? 'selected' : '' ?>><?= esc($label) ?> (<?= esc($key) ?>)</option>
          <?php endforeach; ?>
        </select>
        <div class="form-text">Only one active banner per slot is shown; if you add another for the same slot, set the old one to Hidden.</div>
      </div>
      <div class="col-md-3">
        <label class="form-label">Sort Order</label>
        <input type="number" name="sort_order" class="form-control" value="<?= esc($banner['sort_order'] ?? 0) ?>">
      </div>
      <div class="col-md-3 d-flex align-items-end">
        <div class="form-check">
          <input class="form-check-input" type="checkbox" name="is_active" value="1" id="isActive" <?= (!$isEdit || $banner['is_active']) ? 'checked' : '' ?>>
          <label class="form-check-label" for="isActive">Active</label>
        </div>
      </div>
      <div class="col-md-6">
        <label class="form-label">Image <?= $isEdit ? '' : '*' ?></label>
        <input type="file" name="image" class="form-control" accept="image/*">
        <?php if ($imgUrl): ?><img src="<?= esc($imgUrl) ?>" class="mt-2" style="width:200px;border-radius:8px;"><?php endif; ?>
        <?= view('admin/_image_picker', ['field' => 'image', 'folder' => 'banners', 'current' => $banner['image'] ?? '']) ?>
      </div>
      <div class="col-md-6">
        <label class="form-label">Link URL</label>
        <input type="text" name="link_url" class="form-control" value="<?= esc($banner['link_url'] ?? '#') ?>">
      </div>
      <div class="col-12">
        <label class="form-label">Alt Text</label>
        <input type="text" name="alt_text" class="form-control" value="<?= esc($banner['alt_text'] ?? '') ?>">
      </div>
    </div>
  </div>
  <div class="mt-3">
    <button class="btn btn-primary">Save Banner</button>
    <a href="<?= base_url('admin/banners') ?>" class="btn btn-outline-secondary">Cancel</a>
  </div>
</form>

<?= $this->endSection() ?>
