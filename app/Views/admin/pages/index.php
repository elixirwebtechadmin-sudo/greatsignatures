<?= $this->extend('admin/layout/main') ?>
<?= $this->section('content') ?>

<div class="d-flex justify-content-between align-items-center mb-3 gap-3">
  <div>
    <h5 class="mb-1">Pages</h5>
    <div class="text-muted small">Text pages such as Privacy Policy, Terms Of Use and About Us.</div>
  </div>
  <?php if ($ready): ?><a href="<?= base_url('admin/pages/create') ?>" class="btn btn-primary btn-sm text-nowrap">+ Add Page</a><?php endif; ?>
</div>

<?php if (!$ready): ?>
  <div class="alert alert-warning">
    <b>One database change is needed before you can edit pages.</b> Until then, visitors see the starting text.
    Run <code>php spark migrate</code> in the site folder, or run this in phpMyAdmin (SQL tab) and reload this page:
    <pre class="mb-0 mt-2" style="white-space:pre-wrap;"><?= esc(\App\Models\PageModel::CREATE_SQL) ?>;</pre>
  </div>
<?php else: ?>
<div class="card-box">
  <table class="table align-middle mb-0">
    <thead><tr><th>Title</th><th>Link</th><th>Status</th><th class="text-nowrap">Last changed</th><th class="text-end">Actions</th></tr></thead>
    <tbody>
      <?php foreach ($pages as $p): ?>
      <tr>
        <td><?= esc($p['title']) ?></td>
        <td><code>/<?= esc($p['slug']) ?></code></td>
        <td><span class="badge <?= $p['is_active'] ? 'bg-success' : 'bg-secondary' ?>"><?= $p['is_active'] ? 'Visible' : 'Hidden' ?></span></td>
        <td class="text-nowrap"><?= esc(date('d M Y', strtotime($p['updated_at'] ?? 'now'))) ?></td>
        <td class="text-end text-nowrap">
          <?php if ($p['is_active']): ?><a href="<?= base_url($p['slug']) ?>" target="_blank" class="btn btn-sm btn-outline-secondary">View</a><?php endif; ?>
          <a href="<?= base_url('admin/pages/' . $p['id'] . '/edit') ?>" class="btn btn-sm btn-outline-primary">Edit</a>
          <form action="<?= base_url('admin/pages/' . $p['id'] . '/delete') ?>" method="post" class="d-inline" onsubmit="return confirm('Delete this page? Links to it will stop working.');">
            <?= csrf_field() ?>
            <button class="btn btn-sm btn-outline-danger">Delete</button>
          </form>
        </td>
      </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
</div>
<form action="<?= base_url('admin/pages/restore') ?>" method="post" class="mt-3">
  <?= csrf_field() ?>
  <button class="btn btn-sm btn-outline-secondary">Add missing starting pages</button>
  <span class="text-muted small ms-2">Privacy Policy, Terms, Media Inquiries, About Us and Contact Us. Pages you have are not changed.</span>
</form>
<?php endif; ?>

<?= $this->endSection() ?>
