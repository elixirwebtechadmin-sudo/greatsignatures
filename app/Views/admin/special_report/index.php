<?= $this->extend('admin/layout/main') ?>
<?= $this->section('content') ?>

<div class="mb-3">
  <h5 class="mb-1">Special Report</h5>
  <div class="text-muted small">The "Special reports" box on the homepage, with a photo, a heading and short points.</div>
</div>

<?php if (!$ready): ?>
  <div class="alert alert-warning">The database needs an update first. Go to the <a href="<?= base_url('admin') ?>">Dashboard</a> and click <b>Update database</b>.</div>
<?php else: ?>
<?php
  $r = $report;
  $v = static fn ($f) => esc(old($f, $r[$f] ?? '', false));
  $active = old('title') !== null ? (bool) old('is_active') : (bool) ($r['is_active'] ?? 1);
  $source = old('source', $r['source'] ?? '', false);
?>
<form action="<?= base_url('admin/special-report/update') ?>" method="post" enctype="multipart/form-data">
  <?= csrf_field() ?>

  <div class="card-box mb-3 d-flex align-items-center gap-3" style="border-left:5px solid #198754;">
    <div class="form-check form-switch m-0">
      <input class="form-check-input" type="checkbox" role="switch" name="is_active" value="1" id="isActive" style="width:3em;height:1.5em;" <?= $active ? 'checked' : '' ?>>
      <label class="form-check-label fw-bold ms-2" for="isActive" style="font-size:17px;">Show on homepage</label>
    </div>
  </div>

  <div class="card-box mb-3">
    <label class="form-label fw-semibold" for="source">What the box shows</label>
    <select id="source" name="source" class="form-select" style="max-width:520px;">
      <option value="" <?= $source === '' ? 'selected' : '' ?>>What I type below</option>
      <option value="*" <?= $source === '*' ? 'selected' : '' ?>>Latest news from all RSS feeds (automatic)</option>
      <?php foreach ($categories as $c): ?><option value="<?= esc($c, 'attr') ?>" <?= $source === $c ? 'selected' : '' ?>>Latest news: <?= esc($c) ?> (automatic)</option><?php endforeach; ?>
    </select>
    <div class="form-text">Automatic: the newest article with a photo becomes the main story and the next 4 headlines become the points, each opening its article. Until there is news with a photo, the box shows what you type below.</div>
  </div>

  <div class="card-box mb-3">
    <div class="row g-3">
      <div class="col-md-6">
        <label class="form-label" for="label">Small line above the heading</label>
        <input id="label" name="label" class="form-control" maxlength="150" value="<?= $v('label') ?>" placeholder="Special reports: 24 December 2026">
        <div class="form-text">With automatic news, the date of the article is added after "Special reports".</div>
      </div>
      <div class="col-md-6">
        <label class="form-label" for="link">Heading link</label>
        <input id="link" name="link" class="form-control" maxlength="500" value="<?= $v('link') ?>" placeholder="/news/business or https://...">
      </div>
      <div class="col-12">
        <label class="form-label" for="title">Heading</label>
        <input id="title" name="title" class="form-control" maxlength="255" value="<?= $v('title') ?>">
      </div>
      <div class="col-12">
        <label class="form-label" for="points">Points (one per line)</label>
        <textarea id="points" name="points" class="form-control" rows="6"><?= $v('points') ?></textarea>
      </div>
      <div class="col-md-6">
        <label class="form-label">Photo</label>
        <input type="file" name="image" class="form-control" accept="image/*">
        <?php if (!empty($r['image'])): ?>
          <img src="<?= esc(page_url($r['image'])) ?>" class="mt-2 rounded" style="max-width:220px;max-height:140px;object-fit:cover;" alt="">
          <div class="form-check small mt-1"><input class="form-check-input" type="checkbox" name="remove_image" value="1" id="removeImage"><label class="form-check-label" for="removeImage">Remove photo</label></div>
        <?php endif; ?>
        <?= view('admin/_image_picker', ['field' => 'image', 'folder' => 'articles', 'current' => $r['image'] ?? '']) ?>
      </div>
    </div>
  </div>

  <div class="mb-4">
    <button class="btn btn-primary">Save Special Report</button>
    <a href="<?= base_url() ?>" target="_blank" class="btn btn-outline-secondary">View homepage</a>
  </div>
</form>

<?php if ($preview): ?>
<div class="card-box mb-5">
  <div class="fw-semibold small mb-2">Showing now on the homepage:</div>
  <div class="small text-muted"><?= esc($preview['label']) ?></div>
  <div class="fw-bold"><?= esc($preview['title']) ?></div>
  <ul class="small mb-0"><?php foreach ($preview['points'] as $p): ?><li><?= esc($p['text']) ?></li><?php endforeach; ?></ul>
</div>
<?php endif; ?>
<?php endif; ?>

<?= $this->endSection() ?>
