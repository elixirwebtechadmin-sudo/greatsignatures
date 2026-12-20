<?= $this->extend('admin/layout/main') ?>
<?= $this->section('content') ?>

<div class="d-flex justify-content-between align-items-center mb-3">
  <div>
    <h5 class="m-0">Hero Banners (Homepage Carousel)</h5>
    <p class="text-muted small mb-0">These rotate at the top of the homepage, right below the nav. Drag order isn't supported — use "Sort Order" (lower shows first).</p>
  </div>
  <a href="<?= base_url('admin/hero-banners/create') ?>" class="btn btn-primary btn-sm">+ Add Hero Slide</a>
</div>

<div class="card-box">
  <?php if (empty($banners)): ?>
    <div class="text-center text-muted py-5">
      <div style="font-size:40px;">🖼️</div>
      <p class="mt-2 mb-3">No hero slides yet.</p>
      <a href="<?= base_url('admin/hero-banners/create') ?>" class="btn btn-primary">Add Your First Slide</a>
    </div>
  <?php else: ?>
    <table class="table align-middle">
      <thead>
        <tr>
          <th>Background</th>
          <th>Headline</th>
          <th>Order</th>
          <th>Status</th>
          <th class="text-end">Actions</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($banners as $b): ?>
          <?php $bgUrl = $b['background_image'] ? (strpos($b['background_image'],'http')===0 ? $b['background_image'] : base_url($b['background_image'])) : null; ?>
          <tr>
            <td>
              <?php if ($bgUrl): ?>
                <img src="<?= esc($bgUrl) ?>" style="width:120px;height:64px;object-fit:cover;border-radius:8px;">
              <?php else: ?>
                <div style="width:120px;height:64px;border-radius:8px;background:#e9ecf5;display:flex;align-items:center;justify-content:center;color:#999;font-size:11px;">No image</div>
              <?php endif; ?>
            </td>
            <td>
              <div class="fw-semibold"><?= esc($b['headline']) ?></div>
              <div class="small text-muted"><?= esc($b['tag']) ?></div>
            </td>
            <td><?= (int) $b['sort_order'] ?></td>
            <td>
              <button
                class="btn btn-sm toggle-status-btn <?= $b['is_active'] ? 'btn-success' : 'btn-secondary' ?>"
                data-id="<?= $b['id'] ?>">
                <?= $b['is_active'] ? 'Active' : 'Hidden' ?>
              </button>
            </td>
            <td class="text-end">
              <a href="<?= base_url('admin/hero-banners/' . $b['id'] . '/edit') ?>" class="btn btn-sm btn-outline-primary">Edit</a>
              <form action="<?= base_url('admin/hero-banners/' . $b['id'] . '/delete') ?>" method="post" class="d-inline" onsubmit="return confirm('Delete this hero slide?');">
                <?= csrf_field() ?>
                <button class="btn btn-sm btn-outline-danger">Delete</button>
              </form>
            </td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  <?php endif; ?>
</div>

<?= $this->endSection() ?>

<?php $this->section('scripts'); ?>
<script>
  document.querySelectorAll('.toggle-status-btn').forEach(function (btn) {
    btn.addEventListener('click', function () {
      const id = btn.dataset.id;
      fetch('<?= parse_url(base_url('admin/hero-banners'), PHP_URL_PATH) ?>/' + id + '/toggle-status', {
        method: 'POST',
        headers: { '<?= csrf_header() ?>': '<?= csrf_hash() ?>', 'X-Requested-With': 'XMLHttpRequest' }
      })
        .then(res => res.json())
        .then(data => {
          if (data.success) {
            if (data.status == 1) {
              btn.textContent = 'Active';
              btn.classList.remove('btn-secondary');
              btn.classList.add('btn-success');
            } else {
              btn.textContent = 'Hidden';
              btn.classList.remove('btn-success');
              btn.classList.add('btn-secondary');
            }
          }
        });
    });
  });
</script>
<?php $this->endSection(); ?>
