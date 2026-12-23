<?= $this->extend('admin/layout/main') ?>
<?= $this->section('content') ?>

<div class="d-flex justify-content-between align-items-center mb-3">
  <h5 class="m-0">Home Page Articles</h5>
  <a href="<?= base_url('admin/home-articles/create') ?>" class="btn btn-primary btn-sm">+ Add Article</a>
</div>

<div class="card-box">
  <table class="table align-middle">
    <thead><tr><th>Image</th><th>Section</th><th>Title</th><th>Order</th><th>Status</th><th class="text-end">Actions</th></tr></thead>
    <tbody>
      <?php foreach ($articles as $a): ?>
      <tr>
        <td><?php if ($a['image']): ?><img class="thumb" src="<?= esc(strpos($a['image'],'http')===0 ? $a['image'] : base_url($a['image'])) ?>"><?php endif; ?></td>
        <td><span class="badge bg-info text-dark"><?= esc(['grid1' => 'Layout Row 1', 'grid2' => 'Layout Row 2'][$a['section']] ?? $a['section']) ?></span></td>
        <td><?= esc($a['title']) ?></td>
        <td><?= (int)$a['sort_order'] ?></td>
        <td><?= $a['is_active'] ? '<span class="badge bg-success">Active</span>' : '<span class="badge bg-secondary">Hidden</span>' ?></td>
        <td class="text-end">
          <a href="<?= base_url('admin/home-articles/' . $a['id'] . '/edit') ?>" class="btn btn-sm btn-outline-primary">Edit</a>
          <form action="<?= base_url('admin/home-articles/' . $a['id'] . '/delete') ?>" method="post" class="d-inline" data-confirm="Delete this article?">
            <?= csrf_field() ?>
            <button class="btn btn-sm btn-outline-danger">Delete</button>
          </form>
        </td>
      </tr>
      <?php endforeach; ?>
      <?php if (empty($articles)): ?><tr><td colspan="6" class="text-center text-muted py-4">No articles yet.</td></tr><?php endif; ?>
    </tbody>
  </table>
</div>

<?= $this->endSection() ?>
