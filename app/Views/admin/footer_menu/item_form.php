<?= $this->extend('admin/layout/main') ?>
<?= $this->section('content') ?>

<?php
$isEdit = !empty($item);
$action = $isEdit ? '/admin/footer-menu/items/' . $item['id'] . '/update' : '/admin/footer-menu/items/store';
?>

<h5 class="mb-3"><?= $isEdit ? 'Edit' : 'Add' ?> Footer Link</h5>

<form action="<?= base_url($action) ?>" method="post">
  <?= csrf_field() ?>
  <div class="card-box">
    <div class="row g-3">
      <div class="col-md-6">
        <label class="form-label">Column</label>
        <select name="group_id" class="form-select" required>
          <option value="">-- Select column --</option>
          <?php foreach ($groups as $g): ?>
            <option value="<?= $g['id'] ?>" <?= (($item['group_id'] ?? null) == $g['id']) ? 'selected' : '' ?>><?= esc($g['title']) ?></option>
          <?php endforeach; ?>
        </select>
      </div>
      <div class="col-md-6">
        <label class="form-label">Label</label>
        <input type="text" name="label" class="form-control" value="<?= esc($item['label'] ?? '') ?>" required>
      </div>
      <div class="col-md-6">
        <label class="form-label">Link URL</label>
        <input type="text" name="link" class="form-control" value="<?= esc($item['link'] ?? '#') ?>">
      </div>
      <div class="col-md-3">
        <label class="form-label">Icon (emoji)</label>
        <input type="text" name="icon" class="form-control" value="<?= esc($item['icon'] ?? '') ?>" placeholder="e.g. 🌍">
      </div>
      <div class="col-md-3">
        <label class="form-label">Sort Order</label>
        <input type="number" name="sort_order" class="form-control" value="<?= esc($item['sort_order'] ?? 0) ?>">
      </div>
      <div class="col-md-3 d-flex align-items-end">
        <div class="form-check">
          <input class="form-check-input" type="checkbox" name="is_active" value="1" id="isActive" <?= (!$isEdit || $item['is_active']) ? 'checked' : '' ?>>
          <label class="form-check-label" for="isActive">Active</label>
        </div>
      </div>
    </div>
  </div>
  <div class="mt-3">
    <button class="btn btn-primary">Save Link</button>
    <a href="<?= base_url('admin/footer-menu') ?>" class="btn btn-outline-secondary">Cancel</a>
  </div>
</form>

<?= $this->endSection() ?>
