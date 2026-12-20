<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?= $title ?? 'Admin' ?> · Business Times UK Admin</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
  body { background:#f4f6fb; }
  .sidebar { min-height:100vh; background:#0b1440; color:#cfd6f0; }
  .sidebar a { color:#cfd6f0; display:block; padding:10px 18px; border-radius:8px; text-decoration:none; font-size:14.5px; }
  .sidebar a:hover, .sidebar a.active { background:#152363; color:#fff; }
  .sidebar .brand { color:#f5c400; font-weight:800; padding:18px; font-size:18px; }
  .topbar { background:#fff; border-bottom:1px solid #e5e7f0; padding:14px 24px; display:flex; justify-content:space-between; align-items:center; }
  .card-box { background:#fff; border-radius:10px; border:1px solid #eef0f7; padding:22px; }
  .repeat-row { border:1px solid #eee; border-radius:8px; padding:14px; margin-bottom:10px; background:#fafbff; position:relative; }
  .repeat-remove { position:absolute; top:8px; right:8px; }
  table.table thead { background:#f4f6fb; }
  .thumb { width:44px; height:44px; object-fit:cover; border-radius:6px; }
</style>
</head>
<body>
<div class="d-flex">
  <div class="sidebar" style="width:230px; flex-shrink:0;">
    <div class="brand">BT UK · Admin</div>
    <nav class="px-2">
      <a href="<?= base_url('admin') ?>" class="<?= ($activeMenu ?? '') === 'dashboard' ? 'active' : '' ?>">📊 Dashboard</a>
      <a href="<?= base_url('admin/entrepreneurs') ?>" class="<?= ($activeMenu ?? '') === 'entrepreneurs' ? 'active' : '' ?>">🏆 Entrepreneurs</a>
      <a href="<?= base_url('admin/home-articles') ?>" class="<?= ($activeMenu ?? '') === 'home_articles' ? 'active' : '' ?>">📰 Home Articles</a>
      <a href="<?= base_url('admin/banners') ?>" class="<?= ($activeMenu ?? '') === 'banners' ? 'active' : '' ?>">🖼️ Banners</a>
      <a href="<?= base_url('admin/hero-banners') ?>" class="<?= ($activeMenu ?? '') === 'hero_banners' ? 'active' : '' ?>">🎬 Hero Banners</a>
      <a href="<?= base_url('admin/settings/promo') ?>" class="<?= ($activeMenu ?? '') === 'settings' ? 'active' : '' ?>">⚙️ Homepage Settings</a>
      <a href="<?= base_url('admin/nav-menu') ?>" class="<?= ($activeMenu ?? '') === 'nav_menu' ? 'active' : '' ?>">🧭 Nav Menu</a>
      <a href="<?= base_url('admin/footer-menu') ?>" class="<?= ($activeMenu ?? '') === 'footer_menu' ? 'active' : '' ?>">🦶 Footer Menu</a>
      <a href="<?= base_url('admin/feeds') ?>" class="<?= ($activeMenu ?? '') === 'feeds' ? 'active' : '' ?>">📡 RSS Feeds</a>
      <hr style="border-color:#243069;">
      <a href="<?= base_url() ?>" target="_blank">🌐 View Site</a>
      <a href="<?= base_url('admin/logout') ?>">🚪 Logout</a>
    </nav>
  </div>

  <div class="flex-grow-1">
    <div class="topbar">
      <h5 class="m-0"><?= $title ?? '' ?></h5>
      <div class="text-muted small"><?= esc(session()->get('admin_name') ?? '') ?></div>
    </div>

    <div class="p-4">
      <?php if (session()->getFlashdata('success')): ?>
        <div class="alert alert-success"><?= esc(session()->getFlashdata('success')) ?></div>
      <?php endif; ?>
      <?php if (session()->getFlashdata('error')): ?>
        <div class="alert alert-danger"><?= esc(session()->getFlashdata('error')) ?></div>
      <?php endif; ?>
      <?php if (session()->getFlashdata('errors')): ?>
        <div class="alert alert-danger">
          <ul class="mb-0">
            <?php foreach (session()->getFlashdata('errors') as $err): ?>
              <li><?= esc($err) ?></li>
            <?php endforeach; ?>
          </ul>
        </div>
      <?php endif; ?>

      <?= $this->renderSection('content') ?>
    </div>
  </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<?= $this->renderSection('scripts') ?>
</body>
</html>
