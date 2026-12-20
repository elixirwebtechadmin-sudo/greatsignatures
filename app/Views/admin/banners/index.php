<?= $this->extend('admin/layout/main') ?>
<?= $this->section('content') ?>

<div class="d-flex justify-content-between align-items-center mb-3">
  <h5 class="m-0">Banners</h5>
  <a href="<?= base_url('admin/banners/create') ?>" class="btn btn-primary btn-sm">+ Add Banner</a>
</div>

<div class="card-box">
  <table class="table align-middle">
    <thead><tr><th>Preview</th><th>Slot</th><th>Link</th><th>Status</th><th class="text-end">Actions</th></tr></thead>
    <tbody>
      <?php foreach ($banners as $b): ?>
      <tr>
        <td><img src="<?= esc(strpos($b['image'],'http')===0 ? $b['image'] : base_url($b['image'])) ?>" style="width:120px;border-radius:6px;"></td>
        <td><?= esc($slots[$b['slot']] ?? $b['slot']) ?></td>
        <td class="small text-truncate" style="max-width:180px;"><?= esc($b['link_url']) ?></td>
        <td><?= $b['is_active'] ? '<span class="badge bg-success">Active</span>' : '<span class="badge bg-secondary">Hidden</span>' ?></td>
        <td class="text-end">
          <a href="<?= base_url('admin/banners/' . $b['id'] . '/edit') ?>" class="btn btn-sm btn-outline-primary">Edit</a>
          <form action="<?= base_url('admin/banners/' . $b['id'] . '/delete') ?>" method="post" class="d-inline" onsubmit="return confirm('Delete this banner?');">
            <?= csrf_field() ?>
            <button class="btn btn-sm btn-outline-danger">Delete</button>
          </form>
        </td>
      </tr>
      <?php endforeach; ?>
      <?php if (empty($banners)): ?><tr><td colspan="5" class="text-center text-muted py-4">No banners yet.</td></tr><?php endif; ?>
    </tbody>
  </table>
</div>

<?= $this->endSection() ?>
