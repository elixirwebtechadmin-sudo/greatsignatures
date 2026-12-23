<?= $this->extend('admin/layout/main') ?>
<?= $this->section('content') ?>

<ul class="nav nav-tabs mb-3">
  <li class="nav-item"><a class="nav-link" href="<?= base_url('admin/hero-banners') ?>">Main Banners</a></li>
  <li class="nav-item"><a class="nav-link" href="<?= base_url('admin/settings/promo') ?>">Promo Strip</a></li>
  <li class="nav-item"><a class="nav-link active" href="<?= base_url('admin/settings/footer-brand') ?>">Footer Brand</a></li>
</ul>

<!-- Brand block -->
<form action="<?= base_url('admin/settings/footer-brand/update') ?>" method="post">
  <?= csrf_field() ?>
  <div class="card-box mb-4">
    <h6 class="mb-3">Footer Brand Block</h6>
    <div class="row g-3">
      <div class="col-md-3">
        <label class="form-label">Name</label>
        <input type="text" name="name" class="form-control" value="<?= esc($brand['name'] ?? '') ?>" placeholder="e.g. Great">
      </div>
      <div class="col-md-3">
        <label class="form-label">Highlight (colored word)</label>
        <input type="text" name="highlight" class="form-control" value="<?= esc($brand['highlight'] ?? '') ?>" placeholder="e.g. Signatures">
      </div>
      <div class="col-md-6">
        <label class="form-label">Tagline</label>
        <input type="text" name="tagline" class="form-control" value="<?= esc($brand['tagline'] ?? '') ?>" placeholder="e.g. Trusted names. Timeless stories.">
      </div>
      <div class="col-md-8">
        <label class="form-label">Newsletter / divider strip text</label>
        <input type="text" name="newsletter_text" class="form-control" value="<?= esc($brand['newsletter_text'] ?? '') ?>" placeholder="📩 Subscribe to our newsletter...">
      </div>
      <div class="col-md-4">
        <label class="form-label">Contact Email</label>
        <input type="text" name="email" class="form-control" value="<?= esc($brand['email'] ?? '') ?>">
      </div>
      <div class="col-12">
        <label class="form-label" for="copyright">Copyright line (bottom of every page)</label>
        <?php if (db_connect()->fieldExists('copyright', 'footer_brand')): ?>
        <input type="text" id="copyright" name="copyright" class="form-control" maxlength="255" value="<?= esc($brand['copyright'] ?? '') ?>" placeholder="© {year} World News TV. All rights reserved.">
        <div class="form-text">Write <code>{year}</code> where the current year should go, so it changes by itself every January. Leave empty to show "© <?= date('Y') ?> <?= esc(trim(($brand['name'] ?? '') . ' ' . ($brand['highlight'] ?? ''))) ?>".</div>
        <?php else: ?>
        <div class="alert alert-warning small mb-0">To edit this line, click <b>Update database</b> on the <a href="<?= base_url('admin') ?>">Dashboard</a> first.</div>
        <?php endif; ?>
      </div>
    </div>
  </div>
  <div class="mb-4"><button class="btn btn-primary">Save Brand Block</button></div>
</form>

<!-- Social links -->
<div class="card-box mb-4">
  <h6 class="mb-3">Social Links</h6>
  <table class="table align-middle">
    <thead><tr><th>Label</th><th>Short (icon text)</th><th>Link</th><th>Order</th><th>Status</th><th class="text-end">Actions</th></tr></thead>
    <tbody>
      <?php foreach ($social as $s): ?>
      <tr>
        <td>
          <form id="social-<?= $s['id'] ?>" action="<?= base_url('admin/settings/footer-brand/social/' . $s['id'] . '/update') ?>" method="post">
            <?= csrf_field() ?>
            <input type="text" name="label" form="social-<?= $s['id'] ?>" class="form-control form-control-sm" value="<?= esc($s['label']) ?>">
          </form>
        </td>
        <td><input type="text" name="short" form="social-<?= $s['id'] ?>" class="form-control form-control-sm" value="<?= esc($s['short']) ?>" style="width:70px;"></td>
        <td><input type="text" name="link" form="social-<?= $s['id'] ?>" class="form-control form-control-sm" value="<?= esc($s['link']) ?>"></td>
        <td><input type="number" name="sort_order" form="social-<?= $s['id'] ?>" class="form-control form-control-sm" value="<?= esc($s['sort_order']) ?>" style="width:70px;"></td>
        <td>
          <div class="form-check">
            <input class="form-check-input" type="checkbox" name="is_active" form="social-<?= $s['id'] ?>" value="1" <?= $s['is_active'] ? 'checked' : '' ?>>
          </div>
        </td>
        <td class="text-end">
          <button type="submit" form="social-<?= $s['id'] ?>" class="btn btn-sm btn-outline-primary">Save</button>
          <form action="<?= base_url('admin/settings/footer-brand/social/' . $s['id'] . '/delete') ?>" method="post" class="d-inline" data-confirm="Delete this social link?">
            <?= csrf_field() ?>
            <button class="btn btn-sm btn-outline-danger">Delete</button>
          </form>
        </td>
      </tr>
      <?php endforeach; ?>
      <?php if (empty($social)): ?><tr><td colspan="6" class="text-center text-muted py-3">No social links yet.</td></tr><?php endif; ?>
    </tbody>
  </table>

  <hr>
  <h6 class="mb-3">Add Social Link</h6>
  <form action="<?= base_url('admin/settings/footer-brand/social/store') ?>" method="post">
    <?= csrf_field() ?>
    <div class="row g-3">
      <div class="col-md-3"><input type="text" name="label" class="form-control" placeholder="Label e.g. Facebook"></div>
      <div class="col-md-2"><input type="text" name="short" class="form-control" placeholder="f"></div>
      <div class="col-md-4"><input type="text" name="link" class="form-control" placeholder="https://facebook.com/yourpage"></div>
      <div class="col-md-2"><input type="number" name="sort_order" class="form-control" placeholder="Order" value="0"></div>
      <div class="col-md-1 d-flex align-items-center">
        <div class="form-check">
          <input class="form-check-input" type="checkbox" name="is_active" value="1" checked>
        </div>
      </div>
    </div>
    <div class="mt-2"><button class="btn btn-sm btn-primary">Add Social Link</button></div>
  </form>
</div>

<!-- Legal links -->
<div class="card-box">
  <h6 class="mb-3">Legal / Bottom Bar Links</h6>
  <table class="table align-middle">
    <thead><tr><th>Label</th><th>Link</th><th>Order</th><th>Status</th><th class="text-end">Actions</th></tr></thead>
    <tbody>
      <?php foreach ($legal as $l): ?>
      <tr>
        <form action="<?= base_url('admin/settings/footer-brand/legal/' . $l['id'] . '/update') ?>" method="post">
          <?= csrf_field() ?>
          <td><input type="text" name="label" class="form-control form-control-sm" value="<?= esc($l['label']) ?>"></td>
          <td><input type="text" name="link" class="form-control form-control-sm" value="<?= esc($l['link']) ?>"></td>
          <td><input type="number" name="sort_order" class="form-control form-control-sm" value="<?= esc($l['sort_order']) ?>" style="width:70px;"></td>
          <td>
            <div class="form-check">
              <input class="form-check-input" type="checkbox" name="is_active" value="1" <?= $l['is_active'] ? 'checked' : '' ?>>
            </div>
          </td>
          <td class="text-end">
            <button class="btn btn-sm btn-outline-primary">Save</button>
        </form>
            <form action="<?= base_url('admin/settings/footer-brand/legal/' . $l['id'] . '/delete') ?>" method="post" class="d-inline" data-confirm="Delete this legal link?">
              <?= csrf_field() ?>
              <button class="btn btn-sm btn-outline-danger">Delete</button>
            </form>
          </td>
      </tr>
      <?php endforeach; ?>
      <?php if (empty($legal)): ?><tr><td colspan="5" class="text-center text-muted py-3">No legal links yet.</td></tr><?php endif; ?>
    </tbody>
  </table>

  <hr>
  <h6 class="mb-3">Add Legal Link</h6>
  <form action="<?= base_url('admin/settings/footer-brand/legal/store') ?>" method="post">
    <?= csrf_field() ?>
    <div class="row g-3">
      <div class="col-md-4"><input type="text" name="label" class="form-control" placeholder="e.g. Privacy Policy"></div>
      <div class="col-md-5"><input type="text" name="link" class="form-control" placeholder="/privacy-policy"></div>
      <div class="col-md-2"><input type="number" name="sort_order" class="form-control" placeholder="Order" value="0"></div>
      <div class="col-md-1 d-flex align-items-center">
        <div class="form-check">
          <input class="form-check-input" type="checkbox" name="is_active" value="1" checked>
        </div>
      </div>
    </div>
    <div class="mt-2"><button class="btn btn-sm btn-primary">Add Legal Link</button></div>
  </form>
</div>

<?= $this->endSection() ?>
