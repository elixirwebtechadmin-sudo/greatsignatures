<?= $this->extend('admin/layout/main') ?>
<?= $this->section('content') ?>

<div class="d-flex justify-content-between align-items-center mb-3">
  <h5 class="m-0">Business Profiles</h5>
  <a href="<?= base_url('admin/entrepreneurs/create') ?>" class="btn btn-primary btn-sm">+ Add Business Profile</a>
</div>

<div class="card-box">
  <table class="table align-middle">
    <thead>
      <tr><th>Photo</th><th>Name</th><th>Designation</th><th>Slug</th><th>Status</th><th class="text-end">Actions</th></tr>
    </thead>
    <tbody>
      <?php foreach ($entrepreneurs as $e): ?>
      <tr>
        <td><?php if ($e['photo']): ?><img class="thumb" src="<?= esc(strpos($e['photo'],'http')===0 ? $e['photo'] : base_url($e['photo'])) ?>"><?php endif; ?></td>
        <td><?= esc($e['name']) ?></td>
        <td><?= esc($e['designation']) ?></td>
        <td><code><?= esc($e['slug']) ?></code></td>
        <td><?= $e['is_active'] ? '<span class="badge bg-success">Active</span>' : '<span class="badge bg-secondary">Hidden</span>' ?></td>
        <td class="text-end">
          <a href="<?= esc(base_url($e['slug'])) ?>" target="_blank" class="btn btn-sm btn-outline-secondary">View</a>
          <a href="<?= base_url('admin/entrepreneurs/' . $e['id'] . '/edit') ?>" class="btn btn-sm btn-outline-primary">Edit</a>
          <form action="<?= base_url('admin/entrepreneurs/' . $e['id'] . '/delete') ?>" method="post" class="d-inline" onsubmit="return confirm('Delete this profile? This cannot be undone.');">
            <?= csrf_field() ?>
            <button class="btn btn-sm btn-outline-danger">Delete</button>
          </form>
        </td>
      </tr>
      <?php endforeach; ?>
      <?php if (empty($entrepreneurs)): ?>
        <tr><td colspan="6" class="text-center text-muted py-4">No business profiles yet.</td></tr>
      <?php endif; ?>
    </tbody>
  </table>
</div>

<?= $this->endSection() ?>
