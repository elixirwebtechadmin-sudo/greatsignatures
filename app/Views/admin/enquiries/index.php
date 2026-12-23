<?= $this->extend('admin/layout/main') ?>
<?= $this->section('content') ?>

<div class="d-flex flex-wrap justify-content-between align-items-center mb-3 gap-2">
  <div>
    <h5 class="mb-1">Enquiries</h5>
    <div class="text-muted small">Messages from the "Enquiry: Business" and "Suggest a Profile" forms on business profiles.</div>
  </div>
  <div class="btn-group btn-group-sm">
    <?php foreach (['' => 'All', 'business' => 'Business enquiries', 'suggest' => 'Profile suggestions'] as $k => $l): ?>
    <a href="<?= base_url('admin/enquiries' . ($k ? '?kind=' . $k : '')) ?>" class="btn <?= $kind === $k ? 'btn-primary' : 'btn-outline-primary' ?>"><?= $l ?></a>
    <?php endforeach; ?>
  </div>
</div>

<?php if (!$ready): ?>
  <div class="alert alert-warning">The database needs an update first. Go to the <a href="<?= base_url('admin') ?>">Dashboard</a> and click <b>Update database</b>.</div>
<?php elseif (!$rows): ?>
  <div class="card-box text-muted">No messages yet.</div>
<?php else: ?>
  <?php foreach ($rows as $r): ?>
  <div class="card-box mb-3" style="border-left:5px solid <?= $r['is_read'] ? '#ced4da' : ($r['kind'] === 'suggest' ? '#198754' : '#0d6efd') ?>;">
    <div class="d-flex flex-wrap justify-content-between gap-2 mb-2">
      <div>
        <span class="badge <?= $r['kind'] === 'suggest' ? 'bg-success' : 'bg-primary' ?>"><?= $r['kind'] === 'suggest' ? 'Profile suggestion' : 'Business enquiry' ?></span>
        <?php if (!$r['is_read']): ?><span class="badge bg-warning text-dark">New</span><?php endif; ?>
        <span class="small text-muted ms-1"><?= esc(date('j M Y, g:i a', strtotime($r['created_at']))) ?></span>
        <?php if ($r['profile_name']): ?><span class="small text-muted"> · from the profile of <a href="<?= base_url($r['profile_slug']) ?>" target="_blank"><?= esc($r['profile_name']) ?></a></span><?php endif; ?>
      </div>
      <div class="d-flex gap-2">
        <form action="<?= base_url('admin/enquiries/' . $r['id'] . '/read') ?>" method="post"><?= csrf_field() ?><input type="hidden" name="read" value="<?= $r['is_read'] ? 0 : 1 ?>"><button class="btn btn-sm btn-outline-secondary"><?= $r['is_read'] ? 'Mark as new' : 'Mark as read' ?></button></form>
        <form action="<?= base_url('admin/enquiries/' . $r['id'] . '/delete') ?>" method="post" data-confirm="Delete this message? This cannot be undone."><?= csrf_field() ?><button class="btn btn-sm btn-outline-danger">Delete</button></form>
      </div>
    </div>
    <div class="row g-2 small">
      <div class="col-md-4"><b><?= esc($r['name']) ?></b><br><a href="tel:<?= esc(preg_replace('/[^\d+]/', '', $r['mobile']), 'attr') ?>"><?= esc($r['mobile']) ?></a><?php if ($r['email']): ?><br><a href="mailto:<?= esc($r['email'], 'attr') ?>"><?= esc($r['email']) ?></a><?php endif; ?></div>
      <?php if ($r['kind'] === 'suggest'): ?>
      <div class="col-md-4"><span class="text-muted">Suggests:</span> <b><?= esc($r['suggest_name'] ?: '(no name given)') ?></b><br><a href="tel:<?= esc(preg_replace('/[^\d+]/', '', $r['suggest_mobile']), 'attr') ?>"><?= esc($r['suggest_mobile']) ?></a><?php if ($r['suggest_email']): ?><br><a href="mailto:<?= esc($r['suggest_email'], 'attr') ?>"><?= esc($r['suggest_email']) ?></a><?php endif; ?><?php if ($r['company']): ?><br><?= esc($r['company']) ?><?php endif; ?></div>
      <?php endif; ?>
      <?php if (trim((string) $r['message']) !== ''): ?><div class="col-md"><span class="text-muted"><?= $r['kind'] === 'suggest' ? 'Remark' : 'Message' ?>:</span><div style="white-space:pre-line;"><?= esc($r['message']) ?></div></div><?php endif; ?>
    </div>
  </div>
  <?php endforeach; ?>
<?php endif; ?>

<?= $this->endSection() ?>
