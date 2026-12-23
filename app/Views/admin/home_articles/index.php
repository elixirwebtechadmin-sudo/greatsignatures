<?= $this->extend('admin/layout/main') ?>
<?= $this->section('content') ?>

<div class="d-flex justify-content-between align-items-center mb-3">
  <h5 class="m-0">Layout Rows (homepage articles)</h5>
  <a href="<?= base_url('admin/home-articles/create') ?>" class="btn btn-primary btn-sm">+ Add Article</a>
</div>

<?php
  $categories = array_values(array_unique(array_column((new \App\Models\FeedSourceModel())->where('is_active', 1)->orderBy('category')->findAll(), 'category')));
  $site = \App\Libraries\SiteInfo::get();
?>
<form action="<?= base_url('admin/home-articles/sources') ?>" method="post" class="card-box mb-3">
  <?= csrf_field() ?>
  <h6 class="mb-1">What each row shows</h6>
  <div class="text-muted small mb-3">"Latest news" fills the row by itself with the 3 newest articles from your RSS feeds (Row 2 shows the next 3), updated whenever new news comes in. You can also pick one news category, or show the articles you added below.</div>
  <div class="row g-2 align-items-end">
    <?php foreach (['row1_source' => 'Layout Row 1', 'row2_source' => 'Layout Row 2'] as $field => $label): ?>
    <div class="col-md-5">
      <label class="form-label" for="<?= $field ?>"><?= $label ?></label>
      <select id="<?= $field ?>" name="<?= $field ?>" class="form-select">
        <option value="*" <?= ($site[$field] ?? '') === '*' ? 'selected' : '' ?>>Latest news from all RSS feeds (automatic)</option>
        <option value="" <?= ($site[$field] ?? '') === '' ? 'selected' : '' ?>>The articles below</option>
        <?php foreach ($categories as $c): ?><option value="<?= esc($c, 'attr') ?>" <?= ($site[$field] ?? '') === $c ? 'selected' : '' ?>>News: <?= esc($c) ?></option><?php endforeach; ?>
      </select>
    </div>
    <?php endforeach; ?>
    <div class="col-md-2"><button class="btn btn-primary w-100">Save</button></div>
  </div>
  <div class="form-text">If there are fewer than 3 news articles yet, the row keeps showing the articles below.</div>

  <?php $now = \App\Libraries\LayoutRows::all(); ?>
  <div class="row g-3 mt-2">
    <?php foreach ([1, 2] as $n): ?>
    <div class="col-md-6">
      <div class="fw-semibold small mb-1">Showing now in Layout Row <?= $n ?>:</div>
      <ol class="small mb-0 ps-3">
        <?php foreach ($now[$n] as $card): ?>
        <li><a href="<?= esc(page_url($card['link_url']), 'attr') ?>" target="_blank"><?= esc($card['title']) ?></a><?php if (!empty($card['source'])): ?> <span class="text-muted">(<?= esc($card['source']) ?>)</span><?php endif; ?></li>
        <?php endforeach; ?>
      </ol>
    </div>
    <?php endforeach; ?>
  </div>
</form>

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
