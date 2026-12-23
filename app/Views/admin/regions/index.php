<?= $this->extend('admin/layout/main') ?>
<?= $this->section('content') ?>

<div class="d-flex justify-content-between align-items-center mb-3 gap-3">
  <div>
    <h5 class="mb-1">Country Tabs</h5>
    <div class="text-muted small">The coloured tabs at the top of every page.</div>
  </div>
  <?php if ($ready): ?><a href="<?= base_url('admin/regions/create') ?>" class="btn btn-primary btn-sm text-nowrap">+ Add Tab</a><?php endif; ?>
</div>

<?php if (!$ready): ?>
  <div class="alert alert-warning">The database needs an update first. Go to the <a href="<?= base_url('admin') ?>">Dashboard</a> and click <b>Update database</b>.</div>
<?php else: ?>
<div class="card-box">
  <table class="table align-middle mb-0">
    <thead><tr><th>Tab</th><th>Link</th><th>Order</th><th>Status</th><th class="text-end">Actions</th></tr></thead>
    <tbody>
      <?php foreach ($regions as $r): ?>
      <tr>
        <td>
          <span class="d-inline-flex align-items-center" style="background:<?= esc($r['color'], 'attr') ?>;color:<?= \App\Libraries\SiteInfo::textColor($r['color']) ?>;border-radius:0 10px 10px 0;min-width:170px;height:36px;">
            <?php if ($r['thumb']): ?><img src="<?= esc(page_url($r['thumb'])) ?>" alt="" style="width:36px;height:36px;object-fit:cover;"><?php endif; ?>
            <span class="px-3 small"><?= esc($r['name']) ?></span>
          </span>
        </td>
        <td><?= $r['link'] ? '<code>' . esc($r['link']) . '</code>' : '<span class="text-muted small">Not set: tab is not clickable</span>' ?></td>
        <td><?= (int) $r['sort_order'] ?></td>
        <td><span class="badge <?= $r['is_active'] ? 'bg-success' : 'bg-secondary' ?>"><?= $r['is_active'] ? 'Visible' : 'Hidden' ?></span></td>
        <td class="text-end text-nowrap">
          <a href="<?= base_url('admin/regions/' . $r['id'] . '/edit') ?>" class="btn btn-sm btn-outline-primary">Edit</a>
          <form action="<?= base_url('admin/regions/' . $r['id'] . '/delete') ?>" method="post" class="d-inline" onsubmit="return confirm('Delete this tab?');">
            <?= csrf_field() ?>
            <button class="btn btn-sm btn-outline-danger">Delete</button>
          </form>
        </td>
      </tr>
      <?php endforeach; ?>
      <?php if (!$regions): ?><tr><td colspan="5" class="text-center text-muted py-4">No tabs yet.</td></tr><?php endif; ?>
    </tbody>
  </table>
</div>
<?php endif; ?>

<?= $this->endSection() ?>
