<?= $this->extend('admin/layout/main') ?>
<?= $this->section('content') ?>

<div class="row g-3">
  <div class="col-md-2 col-6">
    <div class="card-box text-center">
      <div class="fs-3 fw-bold"><?= (int)$entrepreneurCount ?></div>
      <div class="text-muted small">Business Profiles</div>
    </div>
  </div>
  <div class="col-md-2 col-6">
    <div class="card-box text-center">
      <div class="fs-3 fw-bold"><?= (int)$articleCount ?></div>
      <div class="text-muted small">Home Articles</div>
    </div>
  </div>
  <div class="col-md-2 col-6">
    <div class="card-box text-center">
      <div class="fs-3 fw-bold"><?= (int)$bannerCount ?></div>
      <div class="text-muted small">Banners</div>
    </div>
  </div>
  <div class="col-md-2 col-6">
    <div class="card-box text-center">
      <div class="fs-3 fw-bold"><?= (int)$navCount ?></div>
      <div class="text-muted small">Nav Items</div>
    </div>
  </div>
  <div class="col-md-2 col-6">
    <div class="card-box text-center">
      <div class="fs-3 fw-bold"><?= (int)$feedCount ?></div>
      <div class="text-muted small">RSS Feeds</div>
    </div>
  </div>
</div>

<div class="card-box mt-4">
  <h6 class="mb-3">Quick links</h6>
  <div class="d-flex flex-wrap gap-2">
    <a href="<?= base_url('admin/entrepreneurs/create') ?>" class="btn btn-outline-primary btn-sm">+ Add Business Profile</a>
    <a href="<?= base_url('admin/home-articles/create') ?>" class="btn btn-outline-primary btn-sm">+ Add Home Article</a>
    <a href="<?= base_url('admin/banners/create') ?>" class="btn btn-outline-primary btn-sm">+ Add Banner</a>
    <a href="<?= base_url('admin/nav-menu/create') ?>" class="btn btn-outline-primary btn-sm">+ Add Nav Item</a>
    <a href="<?= base_url('admin/feeds/create') ?>" class="btn btn-outline-primary btn-sm">+ Add RSS Feed</a>
  </div>
</div>

<?= $this->endSection() ?>
