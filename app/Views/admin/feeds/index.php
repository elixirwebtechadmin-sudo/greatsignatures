<?= $this->extend('admin/layout/main') ?>
<?= $this->section('content') ?>

<div class="d-flex justify-content-between align-items-center mb-3">
  <h5 class="m-0">RSS Feed Sources</h5>
  <a href="<?= base_url('admin/feeds/create') ?>" class="btn btn-primary btn-sm">+ Add Feed</a>
</div>

<p class="text-muted small">News from these feeds is fetched by itself every few minutes. "Last fetch" shows whether the last try worked; click <b>Fetch now</b> to try a feed straight away and see the result. Renaming a category here also updates any nav menu item linked to it.</p>

<div class="card-box">
  <table class="table align-middle">
    <thead><tr><th>Category</th><th>RSS URL</th><th>Source</th><th>Order</th><th>Status</th><th>Last fetch</th><th class="text-end">Actions</th></tr></thead>
    <tbody>
      <?php foreach ($feeds as $f): ?>
      <tr>
        <td><strong><?= esc($f['category']) ?></strong></td>
        <td class="small text-truncate" style="max-width:320px;"><?= esc($f['rss_url']) ?></td>
        <td><?= esc($f['source_name']) ?></td>
        <td><?= (int)$f['sort_order'] ?></td>
        <td><?= $f['is_active'] ? '<span class="badge bg-success">Active</span>' : '<span class="badge bg-secondary">Off</span>' ?></td>
        <td class="small"><?= view('admin/feeds/_status', ['f' => $f]) ?></td>
        <td class="text-end text-nowrap">
          <form action="<?= base_url('admin/feeds/' . $f['id'] . '/fetch') ?>" method="post" class="d-inline"><?= csrf_field() ?><button class="btn btn-sm btn-outline-success">Fetch now</button></form>
          <a href="<?= base_url('admin/feeds/' . $f['id'] . '/edit') ?>" class="btn btn-sm btn-outline-primary">Edit</a>
          <form action="<?= base_url('admin/feeds/' . $f['id'] . '/delete') ?>" method="post" class="d-inline" data-confirm="Delete this feed source?">
            <?= csrf_field() ?>
            <button class="btn btn-sm btn-outline-danger">Delete</button>
          </form>
        </td>
      </tr>
      <?php endforeach; ?>
      <?php if (empty($feeds)): ?><tr><td colspan="7" class="text-center text-muted py-4">No feeds yet.</td></tr><?php endif; ?>
    </tbody>
  </table>
</div>

<?= $this->endSection() ?>
