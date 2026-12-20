<?= $this->extend('admin/layout/main') ?>
<?= $this->section('content') ?>

<?php
$isEdit = !empty($article);
$action = $isEdit ? '/admin/my-news/' . $article['id'] . '/update' : '/admin/my-news/store';
$value  = static fn (string $field, string $default = '') => esc(old($field, $article[$field] ?? $default, false));
$chosen = old('category', $article['category'] ?? '', false);
?>

<h5 class="mb-3"><?= $isEdit ? 'Edit' : 'Write' ?> Article</h5>

<form action="<?= base_url($action) ?>" method="post" enctype="multipart/form-data">
  <?= csrf_field() ?>
  <div class="card-box">
    <div class="row g-3">
      <div class="col-12">
        <label class="form-label" for="title">Headline *</label>
        <input type="text" id="title" name="title" class="form-control" maxlength="250" required value="<?= $value('title') ?>">
      </div>
      <div class="col-md-6">
        <label class="form-label" for="category">Category *</label>
        <select id="category" name="category" class="form-select" required>
          <option value="">Choose…</option>
          <?php foreach ($categories as $c): ?><option value="<?= esc($c) ?>" <?= $c === $chosen ? 'selected' : '' ?>><?= esc($c) ?></option><?php endforeach; ?>
        </select>
        <div class="form-text">These are your active RSS Feeds categories.</div>
      </div>
      <div class="col-md-6">
        <label class="form-label" for="source">Author</label>
        <input type="text" id="source" name="source" class="form-control" maxlength="100" value="<?= $value('source', 'Great Signatures') ?>">
      </div>
      <div class="col-12">
        <label class="form-label" for="image">Photo</label>
        <?php if (!empty($article['image_url'])): ?><div class="mb-2"><img src="<?= esc(page_url($article['image_url'])) ?>" alt="" style="max-height:140px;border-radius:8px;"></div><?php endif; ?>
        <input type="file" id="image" name="image" class="form-control" accept="image/*">
        <div class="form-text">Use only photos you own or have permission to use.</div>
      </div>
      <div class="col-12">
        <label class="form-label" for="description">Short summary *</label>
        <textarea id="description" name="description" class="form-control" rows="3" maxlength="500" required><?= $value('description') ?></textarea>
        <div class="form-text">Shown on the news cards and at the top of the article.</div>
      </div>
      <div class="col-12">
        <label class="form-label" for="content">Full article *</label>
        <textarea id="content" name="content" class="form-control" rows="16" required><?= $value('content') ?></textarea>
        <div class="form-text">Leave an empty line between paragraphs. Start a line with ## for a heading, or with a dash and a space for a bullet point.</div>
      </div>
    </div>
  </div>
  <div class="mt-3">
    <button class="btn btn-primary"><?= $isEdit ? 'Save Changes' : 'Publish Article' ?></button>
    <a href="<?= base_url('admin/my-news') ?>" class="btn btn-outline-secondary">Cancel</a>
  </div>
</form>

<?= $this->endSection() ?>
