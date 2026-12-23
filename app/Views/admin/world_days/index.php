<?= $this->extend('admin/layout/main') ?>
<?= $this->section('content') ?>

<div class="d-flex justify-content-between align-items-center mb-3 gap-3">
  <div>
    <h5 class="mb-1">World Days</h5>
    <div class="text-muted small">International days shown on the homepage and at <a href="<?= base_url('world-days') ?>" target="_blank">/world-days</a>.</div>
  </div>
</div>

<?php if (!$ready): ?>
  <div class="alert alert-warning">The database needs an update first. Go to the <a href="<?= base_url('admin') ?>">Dashboard</a> and click <b>Update database</b>.</div>
<?php else: ?>
<?php
  $e = $edit;
  $v = static fn ($f, $d = '') => esc(old($f, $e[$f] ?? $d, false));
  $active = old('name') !== null ? (bool) old('is_active') : (!$e || $e['is_active']);
?>
<form action="<?= base_url($e ? 'admin/world-days/' . $e['id'] . '/update' : 'admin/world-days/store') ?>" method="post" class="card-box mb-4">
  <?= csrf_field() ?>
  <h6 class="mb-3"><?= $e ? 'Edit day' : 'Add a day' ?></h6>
  <div class="row g-2 align-items-end">
    <div class="col-6 col-md-2">
      <label class="form-label" for="day">Day</label>
      <input type="number" id="day" name="day" min="1" max="31" class="form-control" required value="<?= $v('day') ?>">
    </div>
    <div class="col-6 col-md-2">
      <label class="form-label" for="month">Month</label>
      <select id="month" name="month" class="form-select">
        <?php for ($m = 1; $m <= 12; $m++): ?><option value="<?= $m ?>" <?= (int) old('month', $e['month'] ?? date('n'), false) === $m ? 'selected' : '' ?>><?= date('F', mktime(0, 0, 0, $m, 1)) ?></option><?php endfor; ?>
      </select>
    </div>
    <div class="col-md-4">
      <label class="form-label" for="name">Name *</label>
      <input type="text" id="name" name="name" class="form-control" maxlength="200" required value="<?= $v('name') ?>">
    </div>
    <div class="col-md-4">
      <label class="form-label" for="note">Note</label>
      <input type="text" id="note" name="note" class="form-control" maxlength="255" value="<?= $v('note') ?>" placeholder="Optional, e.g. Not a UN day">
    </div>
    <div class="col-12 d-flex align-items-center gap-3 mt-2">
      <div class="form-check m-0"><input class="form-check-input" type="checkbox" name="is_active" value="1" id="isActive" <?= $active ? 'checked' : '' ?>><label class="form-check-label" for="isActive">Visible</label></div>
      <button class="btn btn-primary btn-sm"><?= $e ? 'Save Day' : 'Add Day' ?></button>
      <?php if ($e): ?><a href="<?= base_url('admin/world-days') ?>" class="btn btn-outline-secondary btn-sm">Cancel</a><?php endif; ?>
    </div>
  </div>
</form>

<div class="card-box">
  <table class="table align-middle mb-0">
    <thead><tr><th>Date</th><th>Name</th><th>Status</th><th class="text-end">Actions</th></tr></thead>
    <tbody>
      <?php foreach ($days as $d): ?>
      <tr>
        <td class="text-nowrap"><?= (int) $d['day'] ?> <?= date('M', mktime(0, 0, 0, (int) $d['month'], 1)) ?></td>
        <td><?= esc($d['name']) ?><?php if ($d['note']): ?><div class="small text-muted"><?= esc($d['note']) ?></div><?php endif; ?></td>
        <td><span class="badge <?= $d['is_active'] ? 'bg-success' : 'bg-secondary' ?>"><?= $d['is_active'] ? 'Visible' : 'Hidden' ?></span></td>
        <td class="text-end text-nowrap">
          <a href="<?= base_url('admin/world-days?edit=' . $d['id']) ?>" class="btn btn-sm btn-outline-primary">Edit</a>
          <form action="<?= base_url('admin/world-days/' . $d['id'] . '/delete') ?>" method="post" class="d-inline" data-confirm="Delete this day from the calendar?">
            <?= csrf_field() ?>
            <button class="btn btn-sm btn-outline-danger">Delete</button>
          </form>
        </td>
      </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
</div>
<?php endif; ?>

<?= $this->endSection() ?>
