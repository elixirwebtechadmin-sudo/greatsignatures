<?= $this->extend('admin/layout/main') ?>
<?= $this->section('content') ?>

<?php
$isEdit = !empty($region);
$action = $isEdit ? '/admin/regions/' . $region['id'] . '/update' : '/admin/regions/store';
$value  = static fn (string $f, $d = '') => esc(old($f, $region[$f] ?? $d, false));
$active = old('name') !== null ? (bool) old('is_active') : (!$isEdit || $region['is_active']);
?>

<h5 class="mb-3"><?= $isEdit ? 'Edit' : 'Add' ?> Country Tab</h5>

<form action="<?= base_url($action) ?>" method="post" enctype="multipart/form-data">
  <?= csrf_field() ?>
  <div class="card-box">
    <div class="row g-3">
      <div class="col-md-6">
        <label class="form-label" for="name">Name *</label>
        <input type="text" id="name" name="name" class="form-control" maxlength="60" required value="<?= $value('name') ?>" placeholder="e.g. India">
      </div>
      <div class="col-md-6">
        <label class="form-label" for="link">Link</label>
        <input type="text" id="link" name="link" class="form-control" maxlength="500" value="<?= $value('link') ?>" placeholder="/news/world or https://...">
        <div class="form-text">Where the tab goes. Leave empty if it should not be clickable yet.</div>
      </div>
      <div class="col-md-3">
        <label class="form-label" for="color">Colour *</label>
        <input type="color" id="color" name="color" class="form-control form-control-color w-100" value="<?= $value('color', '#0b1440') ?>">
      </div>
      <div class="col-md-3">
        <label class="form-label" for="sort">Order</label>
        <input type="number" id="sort" name="sort_order" class="form-control" value="<?= $value('sort_order', '0') ?>">
        <div class="form-text">Smaller numbers come first.</div>
      </div>
      <div class="col-md-6">
        <label class="form-label" for="thumb">Small photo</label>
        <?php if (!empty($region['thumb'])): ?><div class="mb-2"><img src="<?= esc(page_url($region['thumb'])) ?>" alt="" style="width:44px;height:44px;object-fit:cover;"></div><?php endif; ?>
        <input type="file" id="thumb" name="thumb" class="form-control" accept="image/*">
        <div class="form-text">A square photo, such as a landmark of the country.</div>
      </div>
      <div class="col-12">
        <div class="form-check"><input class="form-check-input" type="checkbox" name="is_active" value="1" id="isActive" <?= $active ? 'checked' : '' ?>><label class="form-check-label" for="isActive">Visible on the website</label></div>
      </div>
    </div>
  </div>
  <div class="mt-3">
    <button class="btn btn-primary">Save Tab</button>
    <a href="<?= base_url('admin/regions') ?>" class="btn btn-outline-secondary">Cancel</a>
  </div>
</form>

<?php if ($isEdit): ?>
<div class="card-box mt-4 mb-5" id="feeds">
  <h6 class="mb-1">News feeds for this tab</h6>
  <div class="text-muted small mb-3">News from these RSS feeds shows when visitors click the <b><?= esc($region['name']) ?></b> tab. New news is fetched by itself every few minutes.</div>

  <?php if ($feeds): ?>
  <table class="table table-sm align-middle">
    <thead><tr><th>RSS address</th><th>Source</th><th>Status</th><th>Last fetch</th><th></th></tr></thead>
    <tbody>
      <?php foreach ($feeds as $f): ?>
      <tr>
        <td class="small" style="word-break:break-all;"><?= esc($f['rss_url']) ?></td>
        <td class="small"><?= esc($f['source_name']) ?></td>
        <td><span class="badge <?= $f['is_active'] ? 'bg-success' : 'bg-secondary' ?>"><?= $f['is_active'] ? 'On' : 'Off' ?></span></td>
        <td class="small"><?= view('admin/feeds/_status', ['f' => $f]) ?></td>
        <td class="text-end text-nowrap"><form action="<?= base_url('admin/feeds/' . $f['id'] . '/fetch') ?>" method="post" class="d-inline"><?= csrf_field() ?><input type="hidden" name="back" value="region"><input type="hidden" name="region" value="<?= (int) $region['id'] ?>"><button class="btn btn-sm btn-outline-success">Fetch now</button></form>
          <form class="d-inline" action="<?= base_url('admin/regions/' . $region['id'] . '/feeds/' . $f['id'] . '/delete') ?>" method="post" data-confirm="Remove this feed from the <?= esc($region['name'], 'attr') ?> tab?"><?= csrf_field() ?><button class="btn btn-sm btn-outline-danger">Remove</button></form></td>
      </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
  <?php else: ?>
  <div class="alert alert-light border small">No feeds yet. Add one below.</div>
  <?php endif; ?>

  <form action="<?= base_url('admin/regions/' . $region['id'] . '/feeds') ?>" method="post" class="row g-2 align-items-end">
    <?= csrf_field() ?>
    <div class="col-md-7">
      <label class="form-label" for="rssUrl">RSS feed address *</label>
      <input type="url" id="rssUrl" name="rss_url" class="form-control" required maxlength="500" placeholder="https://www.theguardian.com/world/japan/rss" value="<?= esc(old('rss_url', '', false)) ?>">
    </div>
    <div class="col-md-3">
      <label class="form-label" for="sourceName">Source name</label>
      <input type="text" id="sourceName" name="source_name" class="form-control" maxlength="100" placeholder="e.g. The Guardian" value="<?= esc(old('source_name', '', false)) ?>">
    </div>
    <div class="col-md-2"><button class="btn btn-primary w-100">+ Add Feed</button></div>
  </form>
  <div class="form-text mt-2">Turn a feed on or off, or change it, in <a href="<?= base_url('admin/feeds') ?>">RSS Feeds</a> (its category is "<?= esc($region['name']) ?>").</div>
</div>
<?php endif; ?>

<?= $this->endSection() ?>
