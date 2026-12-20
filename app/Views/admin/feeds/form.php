<?= $this->extend('admin/layout/main') ?>
<?= $this->section('content') ?>

<?php
$isEdit = !empty($feed);
$action = $isEdit ? '/admin/feeds/' . $feed['id'] . '/update' : '/admin/feeds/store';
?>

<h5 class="mb-3"><?= $isEdit ? 'Edit' : 'Add' ?> RSS Feed Source</h5>

<form action="<?= base_url($action) ?>" method="post">
  <?= csrf_field() ?>
  <div class="card-box">
    <div class="row g-3">
      <div class="col-md-6">
        <label class="form-label">Category Name *</label>
        <input type="text" name="category" class="form-control" required value="<?= esc($feed['category'] ?? '') ?>" placeholder="e.g. National, World, Business, Sports">
      </div>
      <div class="col-md-6">
        <label class="form-label">Source Name</label>
        <input type="text" name="source_name" class="form-control" value="<?= esc($feed['source_name'] ?? 'The Hindu') ?>">
      </div>
      <div class="col-12">
        <label class="form-label">RSS Feed URL *</label>
        <input type="url" name="rss_url" class="form-control" required value="<?= esc($feed['rss_url'] ?? '') ?>" placeholder="https://example.com/feed.rss">
      </div>
      <div class="col-md-3">
        <label class="form-label">Sort Order</label>
        <input type="number" name="sort_order" class="form-control" value="<?= esc($feed['sort_order'] ?? 0) ?>">
      </div>
      <div class="col-md-3 d-flex align-items-end">
        <div class="form-check">
          <input class="form-check-input" type="checkbox" name="is_active" value="1" id="isActive" <?= (!$isEdit || $feed['is_active']) ? 'checked' : '' ?>>
          <label class="form-check-label" for="isActive">Active (included in import)</label>
        </div>
      </div>
    </div>
  </div>
  <div class="mt-3">
    <button class="btn btn-primary">Save Feed</button>
    <a href="<?= base_url('admin/feeds') ?>" class="btn btn-outline-secondary">Cancel</a>
  </div>
</form>

<?= $this->endSection() ?>
