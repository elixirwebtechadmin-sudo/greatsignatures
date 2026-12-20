<?= $this->extend('admin/layout/main') ?>
<?= $this->section('content') ?>

<div class="d-flex justify-content-between align-items-center mb-3">
  <h5 class="m-0">Nav Menu</h5>
  <a href="<?= base_url('admin/nav-menu/create') ?>" class="btn btn-primary btn-sm">+ Add Menu Item</a>
</div>

<div class="card-box">
  <table class="table align-middle">
    <thead><tr><th>Label</th><th>Type</th><th>Link</th><th>Badge</th><th>Order</th><th>Status</th><th class="text-end">Actions</th></tr></thead>
    <tbody>
      <?php foreach ($items as $i): ?>
      <tr>
        <td><?= $i['parent_id'] ? '&nbsp;&nbsp;&nbsp;↳ ' : '' ?><?= esc($i['icon']) ?> <?= esc($i['label']) ?></td>
        <td><?= $i['feed_source_id'] ? '<span class="badge bg-warning text-dark">RSS-linked</span>' : ($i['parent_id'] ? 'Submenu' : 'Top-level') ?></td>
        <td class="small"><?= esc($i['link']) ?></td>
        <td><?= $i['badge_text'] ? '<span class="badge bg-danger">'.esc($i['badge_text']).'</span>' : '' ?></td>
        <td><?= (int)$i['sort_order'] ?></td>
        <td><?= $i['is_active'] ? '<span class="badge bg-success">Active</span>' : '<span class="badge bg-secondary">Hidden</span>' ?></td>
        <td class="text-end">
          <a href="<?= base_url('admin/nav-menu/' . $i['id'] . '/edit') ?>" class="btn btn-sm btn-outline-primary">Edit</a>
          <form action="<?= base_url('admin/nav-menu/' . $i['id'] . '/delete') ?>" method="post" class="d-inline" onsubmit="return confirm('Delete this menu item?');">
            <?= csrf_field() ?>
            <button class="btn btn-sm btn-outline-danger">Delete</button>
          </form>
        </td>
      </tr>
      <?php endforeach; ?>
      <?php if (empty($items)): ?><tr><td colspan="7" class="text-center text-muted py-4">No menu items yet.</td></tr><?php endif; ?>
    </tbody>
  </table>
</div>

<?= $this->endSection() ?>
