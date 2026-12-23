<?php
// Result of the last fetch of feed $f
$when = $f['last_fetched_at'] ?? null;
$err  = trim((string) ($f['last_error'] ?? ''));
?>
<?php if (!$when): ?>
  <span class="text-muted">Not fetched yet</span>
<?php elseif ($err !== ''): ?>
  <span class="text-danger fw-semibold">Failed</span> <span class="text-muted"><?= esc(date('j M, g:i a', strtotime($when))) ?></span>
  <div class="text-danger" style="max-width:260px;"><?= esc($err) ?></div>
<?php else: ?>
  <span class="text-success fw-semibold">OK</span> <span class="text-muted"><?= esc(date('j M, g:i a', strtotime($when))) ?></span>
<?php endif; ?>
