<?= $this->extend('admin/layout/main') ?>
<?= $this->section('content') ?>

<div class="d-flex justify-content-between align-items-center mb-3 gap-3">
  <div>
    <h5 class="mb-1">My News</h5>
    <div class="text-muted small">Articles you write yourself. They appear with the feed news on the website.</div>
  </div>
  <?php if ($ready): ?><a href="<?= base_url('admin/my-news/create') ?>" class="btn btn-primary btn-sm text-nowrap">+ Write Article</a><?php endif; ?>
</div>

<?php if (!$ready): ?>
  <div class="alert alert-warning">
    <b>One database change is needed first.</b> Run <code>php spark migrate</code> in the site folder, or run this in phpMyAdmin (SQL tab):
    <pre class="mb-0 mt-2" style="white-space:pre-wrap;">ALTER TABLE `news_feed` ADD `content` MEDIUMTEXT CHARACTER SET utf8mb4 NULL;</pre>
  </div>
<?php else: ?>
<div class="card-box">
  <table class="table align-middle mb-0">
    <thead><tr><th>Photo</th><th>Headline</th><th>Category</th><th>Published</th><th class="text-end">Actions</th></tr></thead>
    <tbody>
      <?php foreach ($articles as $a): ?>
      <tr>
        <td><?php if ($a['image_url']): ?><img class="thumb" src="<?= esc(page_url($a['image_url'])) ?>" alt=""><?php endif; ?></td>
        <td><?= esc($a['title']) ?></td>
        <td><?= esc($a['category']) ?></td>
        <td class="text-nowrap"><?= esc(date('d M Y', strtotime($a['pub_date']))) ?></td>
        <td class="text-end text-nowrap">
          <a href="<?= base_url(\App\Models\NewsFeedModel::articlePath($a)) ?>" target="_blank" class="btn btn-sm btn-outline-secondary">View</a>
          <a href="<?= base_url('admin/my-news/' . $a['id'] . '/edit') ?>" class="btn btn-sm btn-outline-primary">Edit</a>
          <form action="<?= base_url('admin/my-news/' . $a['id'] . '/delete') ?>" method="post" class="d-inline" onsubmit="return confirm('Delete this article? This cannot be undone.');">
            <?= csrf_field() ?>
            <button class="btn btn-sm btn-outline-danger">Delete</button>
          </form>
        </td>
      </tr>
      <?php endforeach; ?>
      <?php if (empty($articles)): ?><tr><td colspan="5" class="text-center text-muted py-4">You haven't written any articles yet.</td></tr><?php endif; ?>
    </tbody>
  </table>
</div>
<?php endif; ?>

<?= $this->endSection() ?>
