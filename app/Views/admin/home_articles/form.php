<?= $this->extend('admin/layout/main') ?>
<?= $this->section('content') ?>

<?php
$isEdit = !empty($article);
$action = $isEdit ? '/admin/home-articles/' . $article['id'] . '/update' : '/admin/home-articles/store';
$imgUrl = $isEdit && $article['image'] ? (strpos($article['image'],'http')===0 ? $article['image'] : base_url($article['image'])) : null;
?>

<h5 class="mb-3"><?= $isEdit ? 'Edit' : 'Add' ?> Home Article</h5>

<form action="<?= base_url($action) ?>" method="post" enctype="multipart/form-data">
  <?= csrf_field() ?>
  <div class="card-box">
    <div class="row g-3">
      <div class="col-md-4">
        <label class="form-label">Section</label>
        <select name="section" class="form-select">
          <option value="grid1" <?= (($article['section'] ?? '') === 'grid1') ? 'selected' : '' ?>>Layout Row 1 (top row)</option>
          <option value="grid2" <?= (($article['section'] ?? '') === 'grid2') ? 'selected' : '' ?>>Layout Row 2 (second row)</option>
        </select>
      </div>
      <div class="col-md-4">
        <label class="form-label">Sort Order</label>
        <input type="number" name="sort_order" class="form-control" value="<?= esc($article['sort_order'] ?? 0) ?>">
      </div>
      <div class="col-md-4 d-flex align-items-end">
        <div class="form-check">
          <input class="form-check-input" type="checkbox" name="is_active" value="1" id="isActive" <?= (!$isEdit || $article['is_active']) ? 'checked' : '' ?>>
          <label class="form-check-label" for="isActive">Visible on site</label>
        </div>
      </div>
      <div class="col-12">
        <label class="form-label">Title</label>
        <input type="text" name="title" class="form-control" required value="<?= esc($article['title'] ?? '') ?>">
      </div>
      <div class="col-12">
        <label class="form-label">Description</label>
        <textarea name="description" class="form-control" rows="3"><?= esc($article['description'] ?? '') ?></textarea>
      </div>
      <div class="col-md-6">
        <label class="form-label">Image</label>
        <input type="file" name="image" class="form-control" accept="image/*">
        <?= view('admin/_image_picker', ['field' => 'image', 'folder' => 'articles', 'current' => $article['image'] ?? '']) ?>
        <?php if ($imgUrl): ?><img src="<?= esc($imgUrl) ?>" class="mt-2" style="width:140px;border-radius:8px;"><?php endif; ?>
      </div>
      <div class="col-md-3">
        <label class="form-label">Link URL</label>
        <input type="text" name="link_url" class="form-control" value="<?= esc($article['link_url'] ?? '#') ?>">
      </div>
      <div class="col-md-3">
        <label class="form-label">Link Text</label>
        <input type="text" name="link_text" class="form-control" value="<?= esc($article['link_text'] ?? 'READ MORE') ?>">
      </div>
    </div>
  </div>
  <div class="mt-3">
    <button class="btn btn-primary">Save Article</button>
    <a href="<?= base_url('admin/home-articles') ?>" class="btn btn-outline-secondary">Cancel</a>
  </div>
</form>

<?= $this->endSection() ?>
