<?= $this->extend('admin/layout/main') ?>
<?= $this->section('content') ?>

<div class="mb-3">
  <h5 class="mb-1">Event Boxes</h5>
  <div class="text-muted small">Boxes shown side by side under the World Days strip on the homepage, such as Events by Country and Trade Shows.</div>
</div>

<?php if (!$ready): ?>
  <div class="alert alert-warning">The database needs an update first. Go to the <a href="<?= base_url('admin') ?>">Dashboard</a> and click <b>Update database</b>.</div>
<?php else: ?>
<?php
  $e = $edit;
  $v = static fn ($f, $d = '') => esc(old($f, $e[$f] ?? $d, false));
  $active = old('title') !== null ? (bool) old('is_active') : (!$e || $e['is_active']);
?>
<form action="<?= base_url($e ? 'admin/event-boxes/' . $e['id'] . '/update' : 'admin/event-boxes/store') ?>" method="post" class="card-box mb-4">
  <?= csrf_field() ?>
  <h6 class="mb-3"><?= $e ? 'Edit box' : 'Add a box' ?></h6>
  <div class="row g-2">
    <div class="col-md-4"><label class="form-label" for="title">Title *</label><input id="title" name="title" class="form-control" maxlength="120" required value="<?= $v('title') ?>"></div>
    <div class="col-md-8"><label class="form-label" for="text">Text</label><input id="text" name="text" class="form-control" maxlength="500" value="<?= $v('text') ?>"></div>
    <div class="col-md-4"><label class="form-label" for="button_text">Button text</label><input id="button_text" name="button_text" class="form-control" maxlength="60" value="<?= $v('button_text') ?>" placeholder="See more"></div>
    <div class="col-md-6"><label class="form-label" for="link">Link</label><input id="link" name="link" class="form-control" maxlength="500" value="<?= $v('link') ?>" placeholder="https://... or /page"></div>
    <div class="col-md-2"><label class="form-label" for="sort_order">Order</label><input id="sort_order" name="sort_order" type="number" class="form-control" value="<?= $v('sort_order', '0') ?>"></div>
    <div class="col-12 d-flex align-items-center gap-3 mt-2">
      <div class="form-check m-0"><input class="form-check-input" type="checkbox" name="is_active" value="1" id="isActive" <?= $active ? 'checked' : '' ?>><label class="form-check-label" for="isActive">Visible</label></div>
      <button class="btn btn-primary btn-sm"><?= $e ? 'Save Box' : 'Add Box' ?></button>
      <?php if ($e): ?><a href="<?= base_url('admin/event-boxes') ?>" class="btn btn-outline-secondary btn-sm">Cancel</a><?php endif; ?>
    </div>
  </div>
</form>

<div class="card-box">
  <table class="table align-middle mb-0">
    <thead><tr><th>Order</th><th>Box</th><th>Link</th><th>Status</th><th class="text-end">Actions</th></tr></thead>
    <tbody>
      <?php foreach ($boxes as $b): ?>
      <tr>
        <td><?= (int) $b['sort_order'] ?></td>
        <td><b><?= esc($b['title']) ?></b><div class="small text-muted"><?= esc($b['text']) ?></div></td>
        <td class="small"><?php if ($b['link']): ?><a href="<?= esc(page_url($b['link'])) ?>" target="_blank"><?= esc($b['link']) ?></a><?php endif; ?></td>
        <td><span class="badge <?= $b['is_active'] ? 'bg-success' : 'bg-secondary' ?>"><?= $b['is_active'] ? 'Visible' : 'Hidden' ?></span></td>
        <td class="text-end text-nowrap">
          <a href="<?= base_url('admin/event-boxes?edit=' . $b['id']) ?>" class="btn btn-sm btn-outline-primary">Edit</a>
          <form action="<?= base_url('admin/event-boxes/' . $b['id'] . '/delete') ?>" method="post" class="d-inline" data-confirm="Delete this box?"><?= csrf_field() ?><button class="btn btn-sm btn-outline-danger">Delete</button></form>
        </td>
      </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
</div>
<?php endif; ?>

<?= $this->endSection() ?>
