<?= $this->extend('admin/layout/main') ?>
<?= $this->section('content') ?>

<?php
$isEdit = !empty($group);
$action = $isEdit ? '/admin/footer-menu/groups/' . $group['id'] . '/update' : '/admin/footer-menu/groups/store';
?>

<h5 class="mb-3"><?= $isEdit ? 'Edit' : 'Add' ?> Footer Column</h5>

<form action="<?= base_url($action) ?>" method="post">
  <?= csrf_field() ?>
  <div class="card-box">
    <div class="row g-3">
      <div class="col-md-8">
        <label class="form-label">Column Title</label>
        <input type="text" name="title" class="form-control" value="<?= esc($group['title'] ?? '') ?>" placeholder="e.g. Regions, Sections, Company" required>
      </div>
      <div class="col-md-4">
        <label class="form-label">Sort Order</label>
        <input type="number" name="sort_order" class="form-control" value="<?= esc($group['sort_order'] ?? 0) ?>">
      </div>
    </div>
  </div>
  <div class="mt-3">
    <button class="btn btn-primary">Save Column</button>
    <a href="<?= base_url('admin/footer-menu') ?>" class="btn btn-outline-secondary">Cancel</a>
  </div>
</form>

<?= $this->endSection() ?>
