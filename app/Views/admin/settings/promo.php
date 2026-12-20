<?= $this->extend('admin/layout/main') ?>
<?= $this->section('content') ?>

<ul class="nav nav-tabs mb-3">
  <li class="nav-item"><a class="nav-link" href="<?= base_url('admin/hero-banners') ?>">Hero Banners</a></li>
  <li class="nav-item"><a class="nav-link active" href="<?= base_url('admin/settings/promo') ?>">Promo Strip</a></li>
  <li class="nav-item"><a class="nav-link" href="<?= base_url('admin/settings/call-widget') ?>">Call Widget</a></li>
  <li class="nav-item"><a class="nav-link" href="<?= base_url('admin/settings/footer-brand') ?>">Footer Brand</a></li>
</ul>

<form action="<?= base_url('admin/settings/promo/update') ?>" method="post">
  <?= csrf_field() ?>
  <div class="card-box">
    <h6 class="mb-3">Promo Strip (top banner below navbar)</h6>
    <div class="row g-3">
      <div class="col-md-2">
        <label class="form-label">Icon (emoji)</label>
        <input type="text" name="icon" class="form-control" value="<?= esc($promo['icon'] ?? '📢') ?>">
      </div>
      <div class="col-md-10">
        <label class="form-label">Text</label>
        <input type="text" name="text" class="form-control" value="<?= esc($promo['text'] ?? '') ?>">
      </div>
      <div class="col-md-4">
        <label class="form-label">Button Text</label>
        <input type="text" name="button_text" class="form-control" value="<?= esc($promo['button_text'] ?? '') ?>">
      </div>
      <div class="col-md-8">
        <label class="form-label">Button Link</label>
        <input type="text" name="button_link" class="form-control" value="<?= esc($promo['button_link'] ?? '#') ?>">
      </div>
      <div class="col-12">
        <div class="form-check">
          <input class="form-check-input" type="checkbox" name="is_active" value="1" id="isActive" <?= (!isset($promo['is_active']) || $promo['is_active']) ? 'checked' : '' ?>>
          <label class="form-check-label" for="isActive">Show promo strip</label>
        </div>
      </div>
    </div>
  </div>
  <div class="mt-3"><button class="btn btn-primary">Save Promo Strip</button></div>
</form>

<?= $this->endSection() ?>
