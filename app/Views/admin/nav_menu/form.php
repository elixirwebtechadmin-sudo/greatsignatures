<?= $this->extend('admin/layout/main') ?>
<?= $this->section('content') ?>

<?php
$isEdit = !empty($item);
$action = $isEdit ? '/admin/nav-menu/' . $item['id'] . '/update' : '/admin/nav-menu/store';
?>

<h5 class="mb-3"><?= $isEdit ? 'Edit' : 'Add' ?> Nav Menu Item</h5>

<form action="<?= base_url($action) ?>" method="post">
  <?= csrf_field() ?>
  <div class="card-box">
    <div class="row g-3">
      <div class="col-md-6">
        <label class="form-label">Parent (leave blank for top-level menu)</label>
        <select name="parent_id" class="form-select">
          <option value="">-- Top level --</option>
          <?php foreach ($parents as $p): ?>
            <option value="<?= $p['id'] ?>" <?= (($item['parent_id'] ?? null) == $p['id']) ? 'selected' : '' ?>><?= esc($p['label']) ?></option>
          <?php endforeach; ?>
        </select>
      </div>
      <div class="col-md-6">
        <label class="form-label">Link to an RSS Feed (optional)</label>
        <select name="feed_source_id" class="form-select">
          <option value="">-- Not linked to a feed --</option>
          <?php foreach ($feeds as $f): ?>
            <option value="<?= $f['id'] ?>" <?= (($item['feed_source_id'] ?? null) == $f['id']) ? 'selected' : '' ?>><?= esc($f['category']) ?></option>
          <?php endforeach; ?>
        </select>
        <div class="form-text">If linked, the label shown on the site always matches this feed's category name — rename the feed in RSS Feeds and this menu item updates automatically.</div>
      </div>
      <div class="col-md-6">
        <label class="form-label">Label (used only if not linked to a feed)</label>
        <input type="text" name="label" class="form-control" value="<?= esc($item['label'] ?? '') ?>">
      </div>
      <div class="col-md-6">
        <label class="form-label">Link URL</label>
        <input type="text" name="link" class="form-control" value="<?= esc($item['link'] ?? '#') ?>">
      </div>
      <div class="col-md-3">
        <label class="form-label">Icon (emoji)</label>
        <input type="text" name="icon" class="form-control" value="<?= esc($item['icon'] ?? '') ?>">
      </div>
      <div class="col-md-3">
        <label class="form-label">Badge Text</label>
        <input type="text" name="badge_text" class="form-control" value="<?= esc($item['badge_text'] ?? '') ?>" placeholder="e.g. NEW, FEATURED">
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
    <button class="btn btn-primary">Save Menu Item</button>
    <a href="<?= base_url('admin/nav-menu') ?>" class="btn btn-outline-secondary">Cancel</a>
  </div>
</form>

<?= $this->endSection() ?>
