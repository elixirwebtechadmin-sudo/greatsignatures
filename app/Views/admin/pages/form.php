<?= $this->extend('admin/layout/main') ?>
<?= $this->section('content') ?>

<?php
$isEdit = !empty($page);
$action = $isEdit ? '/admin/pages/' . $page['id'] . '/update' : '/admin/pages/store';
$value  = static fn (string $field) => esc(old($field, $page[$field] ?? ($prefill[$field] ?? ''), false));
// After an error, an unticked box must stay unticked
$active = old('title') !== null ? (bool) old('is_active') : (!$isEdit || $page['is_active']);
?>

<h5 class="mb-3"><?= $isEdit ? 'Edit' : 'Add' ?> Page</h5>

<form action="<?= base_url($action) ?>" method="post">
  <?= csrf_field() ?>
  <?php if (!empty($from)): ?>
    <input type="hidden" name="from_type" value="<?= esc($from['type'], 'attr') ?>">
    <input type="hidden" name="from_id" value="<?= (int) $from['id'] ?>">
    <div class="alert alert-info py-2">When you save, the <?= $from['type'] === 'footer_item' ? 'footer' : 'menu' ?> link will open this page.</div>
  <?php endif; ?>
  <div class="card-box">
    <div class="row g-3">
      <div class="col-md-6">
        <label class="form-label" for="title">Title *</label>
        <input type="text" id="title" name="title" class="form-control" maxlength="150" required value="<?= $value('title') ?>">
      </div>
      <div class="col-md-6">
        <label class="form-label" for="slug">Page link</label>
        <input type="text" id="slug" name="slug" class="form-control" maxlength="150" value="<?= $value('slug') ?>" placeholder="about-us">
        <div class="form-text"><?= $isEdit ? 'If you change this, also change it in the footer or menu.' : 'Leave blank to make it from the title.' ?></div>
      </div>
      <div class="col-md-6">
        <?php $layoutNow = old('layout', $page['layout'] ?? 'text', false); ?>
        <label class="form-label" for="layout">Layout</label>
        <select id="layout" name="layout" class="form-select">
          <option value="text" <?= $layoutNow === 'text' ? 'selected' : '' ?>>Text page</option>
          <option value="az" <?= $layoutNow === 'az' ? 'selected' : '' ?>>List in alphabetical order (A to Z)</option>
          <option value="numbered" <?= $layoutNow === 'numbered' ? 'selected' : '' ?>>Numbered boxes</option>
        </select>
        <div class="form-text">For the two list layouts, write each entry on its own line starting with a dash and a space, like: <code>- Name — short description</code>. The order is done for you.</div>
      </div>
      <div class="col-12">
        <label class="form-label" for="content">Page text *</label>
        <textarea id="content" name="content" class="form-control" rows="22" required><?= $value('content') ?></textarea>
        <div class="form-text">Leave an empty line between paragraphs. Start a line with ## for a heading, or with a dash and a space for a bullet point. Links: [text](/news/africa) or [text](https://example.com).</div>
      </div>
      <div class="col-12">
        <div class="form-check">
          <input class="form-check-input" type="checkbox" name="is_active" value="1" id="isActive" <?= $active ? 'checked' : '' ?>>
          <label class="form-check-label" for="isActive">Visible on the website</label>
        </div>
      </div>
    </div>
  </div>
  <div class="mt-3">
    <button class="btn btn-primary">Save Page</button>
    <a href="<?= base_url('admin/pages') ?>" class="btn btn-outline-secondary">Cancel</a>
  </div>
</form>

<?= $this->endSection() ?>
