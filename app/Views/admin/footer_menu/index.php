<?= $this->extend('admin/layout/main') ?>
<?= $this->section('content') ?>

<div class="d-flex justify-content-between align-items-center mb-1">
  <h5 class="m-0">Footer Menu</h5>
  <div>
    <a href="<?= base_url('admin/footer-menu/groups/create') ?>" class="btn btn-outline-primary btn-sm">+ Add Column</a>
    <a href="<?= base_url('admin/footer-menu/items/create') ?>" class="btn btn-primary btn-sm">+ Add Link</a>
  </div>
</div>

<p class="text-muted small mb-3">For each link: <b>View</b> opens it on the website, and <b>Page content</b> lets you write the page it opens (or add it if there is none yet).</p>

<div class="card-box mb-4">
  <h6 class="mb-3">Footer Columns</h6>
  <table class="table align-middle">
    <thead><tr><th>Title</th><th>Order</th><th class="text-end">Actions</th></tr></thead>
    <tbody>
      <?php foreach ($groups as $g): ?>
      <tr>
        <td><?= esc($g['title']) ?></td>
        <td><?= (int) $g['sort_order'] ?></td>
        <td class="text-end">
          <a href="<?= base_url('admin/footer-menu/groups/' . $g['id'] . '/edit') ?>" class="btn btn-sm btn-outline-primary">Edit</a>
          <form action="<?= base_url('admin/footer-menu/groups/' . $g['id'] . '/delete') ?>" method="post" class="d-inline" data-confirm="Delete this column and all its links?">
            <?= csrf_field() ?>
            <button class="btn btn-sm btn-outline-danger">Delete</button>
          </form>
        </td>
      </tr>
      <?php endforeach; ?>
      <?php if (empty($groups)): ?><tr><td colspan="3" class="text-center text-muted py-3">No footer columns yet.</td></tr><?php endif; ?>
    </tbody>
  </table>
</div>

<div class="card-box">
  <h6 class="mb-3">Footer Links</h6>
  <table class="table align-middle">
    <thead><tr><th>Column</th><th>Label</th><th>Link</th><th>Order</th><th>Status</th><th class="text-end">Actions</th></tr></thead>
    <tbody>
      <?php foreach ($items as $i): ?>
      <tr>
        <td><?= esc($groupsById[$i['group_id']]['title'] ?? '—') ?></td>
        <td><?= esc($i['icon']) ?> <?= esc($i['label']) ?></td>
        <td class="small"><?= $i['link'] && $i['link'] !== '#' ? esc($i['link']) : '<span class="text-danger">No link yet</span>' ?></td>
        <td><?= (int) $i['sort_order'] ?></td>
        <td><?= $i['is_active'] ? '<span class="badge bg-success">Active</span>' : '<span class="badge bg-secondary">Hidden</span>' ?></td>
        <td class="text-end">
          <?= view('admin/_link_actions', ['link' => $i['link'], 'label' => $i['label'], 'type' => 'footer_item', 'id' => $i['id']]) ?>
          <a href="<?= base_url('admin/footer-menu/items/' . $i['id'] . '/edit') ?>" class="btn btn-sm btn-outline-primary">Edit</a>
          <form action="<?= base_url('admin/footer-menu/items/' . $i['id'] . '/delete') ?>" method="post" class="d-inline" data-confirm="Delete this footer link?">
            <?= csrf_field() ?>
            <button class="btn btn-sm btn-outline-danger">Delete</button>
          </form>
        </td>
      </tr>
      <?php endforeach; ?>
      <?php if (empty($items)): ?><tr><td colspan="6" class="text-center text-muted py-3">No footer links yet.</td></tr><?php endif; ?>
    </tbody>
  </table>
</div>

<?= $this->endSection() ?>
