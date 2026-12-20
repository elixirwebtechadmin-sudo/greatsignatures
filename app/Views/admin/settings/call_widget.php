<?= $this->extend('admin/layout/main') ?>
<?= $this->section('content') ?>

<ul class="nav nav-tabs mb-3">
  <li class="nav-item"><a class="nav-link" href="<?= base_url('admin/hero-banners') ?>">Hero Banners</a></li>
  <li class="nav-item"><a class="nav-link" href="<?= base_url('admin/settings/promo') ?>">Promo Strip</a></li>
  <li class="nav-item"><a class="nav-link active" href="<?= base_url('admin/settings/call-widget') ?>">Call Widget</a></li>
  <li class="nav-item"><a class="nav-link" href="<?= base_url('admin/settings/footer-brand') ?>">Footer Brand</a></li>
</ul>

<form action="<?= base_url('admin/settings/call-widget/update') ?>" method="post">
  <?= csrf_field() ?>
  <div class="card-box">
    <h6 class="mb-3">Floating Call Widget</h6>
    <div class="row g-3">
      <div class="col-md-2">
        <label class="form-label">Icon</label>
        <input type="text" name="icon" class="form-control" value="<?= esc($call['icon'] ?? '📞') ?>">
      </div>
      <div class="col-md-5">
        <label class="form-label">Title</label>
        <input type="text" name="title" class="form-control" value="<?= esc($call['title'] ?? '') ?>">
      </div>
      <div class="col-md-5">
        <label class="form-label">Phone</label>
        <input type="text" name="phone" class="form-control" value="<?= esc($call['phone'] ?? '') ?>">
      </div>
      <div class="col-md-6">
        <label class="form-label">Timing</label>
        <input type="text" name="timing" class="form-control" value="<?= esc($call['timing'] ?? '') ?>">
      </div>
      <div class="col-12">
        <div class="form-check">
          <input class="form-check-input" type="checkbox" name="is_active" value="1" id="isActive" <?= (!isset($call['is_active']) || $call['is_active']) ? 'checked' : '' ?>>
          <label class="form-check-label" for="isActive">Show call widget</label>
        </div>
      </div>
    </div>
  </div>
  <div class="mt-3"><button class="btn btn-primary">Save Call Widget</button></div>
</form>

<?= $this->endSection() ?>
