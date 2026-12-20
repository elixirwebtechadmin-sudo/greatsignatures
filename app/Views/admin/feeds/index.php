<?= $this->extend('admin/layout/main') ?>
<?= $this->section('content') ?>

<div class="d-flex justify-content-between align-items-center mb-3">
  <h5 class="m-0">RSS Feed Sources</h5>
  <a href="<?= base_url('admin/feeds/create') ?>" class="btn btn-primary btn-sm">+ Add Feed</a>
</div>

<p class="text-muted small">These feeds are used by <code>NewsImport::importFeeds()</code> to pull articles. Renaming a category here also updates any nav menu item linked to it.</p>

<div class="card-box">
  <table class="table align-middle">
    <thead><tr><th>Category</th><th>RSS URL</th><th>Source</th><th>Order</th><th>Status</th><th class="text-end">Actions</th></tr></thead>
    <tbody>
      <?php foreach ($feeds as $f): ?>
      <tr>
        <td><strong><?= esc($f['category']) ?></strong></td>
        <td class="small text-truncate" style="max-width:320px;"><?= esc($f['rss_url']) ?></td>
        <td><?= esc($f['source_name']) ?></td>
        <td><?= (int)$f['sort_order'] ?></td>
        <td><?= $f['is_active'] ? '<span class="badge bg-success">Active</span>' : '<span class="badge bg-secondary">Off</span>' ?></td>
        <td class="text-end">
          <a href="<?= base_url('admin/feeds/' . $f['id'] . '/edit') ?>" class="btn btn-sm btn-outline-primary">Edit</a>
          <form action="<?= base_url('admin/feeds/' . $f['id'] . '/delete') ?>" method="post" class="d-inline" onsubmit="return confirm('Delete this feed source?');">
            <?= csrf_field() ?>
            <button class="btn btn-sm btn-outline-danger">Delete</button>
          </form>
        </td>
      </tr>
      <?php endforeach; ?>
      <?php if (empty($feeds)): ?><tr><td colspan="6" class="text-center text-muted py-4">No feeds yet.</td></tr><?php endif; ?>
    </tbody>
  </table>
</div>

<?= $this->endSection() ?>
