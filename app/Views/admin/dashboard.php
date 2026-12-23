<?= $this->extend('admin/layout/main') ?>
<?= $this->section('content') ?>

<?php if (!empty($pendingUpdates)): ?>
<div class="alert alert-warning d-flex flex-wrap align-items-center justify-content-between gap-3">
  <div><b>The database needs <?= count($pendingUpdates) ?> update<?= count($pendingUpdates) > 1 ? 's' : '' ?></b> for the latest features. Back up the database first.</div>
  <form action="<?= base_url('admin/database/update') ?>" method="post" data-confirm="Have you backed up the database? Click OK to update it now.">
    <?= csrf_field() ?>
    <button class="btn btn-warning btn-sm">Update database</button>
  </form>
</div>
<?php endif; ?>

<div class="row g-3">
  <?php foreach ([
      ['admin/entrepreneurs', $entrepreneurCount, 'Business Profiles'],
      ['admin/home-articles', $articleCount, 'Layout Row Articles'],
      ['admin/banners', $bannerCount, 'Banners'],
      ['admin/nav-menu', $navCount, 'Nav Items'],
      ['admin/feeds', $feedCount, 'RSS Feeds'],
  ] as [$url, $count, $label]): ?>
  <div class="col-md-2 col-6">
    <a class="card-box text-center d-block text-decoration-none text-reset dash-link" href="<?= base_url($url) ?>">
      <div class="fs-3 fw-bold"><?= (int) $count ?></div>
      <div class="text-muted small"><?= $label ?> →</div>
    </a>
  </div>
  <?php endforeach; ?>
</div>
<style>.dash-link { transition:box-shadow .15s, transform .15s; } .dash-link:hover { box-shadow:0 6px 18px rgba(0,0,0,.12); transform:translateY(-2px); }</style>

<div class="card-box mt-4">
  <h6 class="mb-3">Quick links</h6>
  <div class="d-flex flex-wrap gap-2">
    <a href="<?= base_url('admin/entrepreneurs/create') ?>" class="btn btn-outline-primary btn-sm">+ Add Business Profile</a>
    <a href="<?= base_url('admin/home-articles/create') ?>" class="btn btn-outline-primary btn-sm">+ Add Layout Row Article</a>
    <a href="<?= base_url('admin/banners/create') ?>" class="btn btn-outline-primary btn-sm">+ Add Banner</a>
    <a href="<?= base_url('admin/nav-menu/create') ?>" class="btn btn-outline-primary btn-sm">+ Add Nav Item</a>
    <a href="<?= base_url('admin/feeds/create') ?>" class="btn btn-outline-primary btn-sm">+ Add RSS Feed</a>
  </div>
</div>

<?= $this->endSection() ?>
