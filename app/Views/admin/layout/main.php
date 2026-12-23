<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?= $title ?? 'Admin' ?> · Great Signatures Admin</title>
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
  .sidebar { width:230px; flex-shrink:0; }
  .admin-main { flex:1; min-width:0; }
  .admin-main img { max-width:100%; }
  .admin-menu-btn { display:none; }
  @media (max-width:991px) {
    .sidebar { position:fixed; inset:0 auto 0 0; z-index:1040; min-height:0; overflow-y:auto; visibility:hidden; transform:translateX(-100%); transition:transform .2s, visibility .2s; }
    .admin-menu-open .sidebar { visibility:visible; transform:none; box-shadow:0 0 0 100vmax rgba(5,10,35,.5); }
    .admin-menu-btn { display:inline-block; }
    .topbar { padding:10px 16px; }
    .card-box { padding:16px; overflow-x:auto; }
    .card-box > table { min-width:620px; }
    .nav-tabs, .nav-pills { flex-wrap:wrap; }
  }
</style>
</head>
<body>
<div class="d-flex">
  <div class="sidebar" id="adminSidebar">
    <div class="brand">GS · Admin</div>
    <nav class="px-2">
      <a href="<?= base_url('admin') ?>" class="<?= ($activeMenu ?? '') === 'dashboard' ? 'active' : '' ?>">📊 Dashboard</a>
      <a href="<?= base_url('admin/entrepreneurs') ?>" class="<?= ($activeMenu ?? '') === 'entrepreneurs' ? 'active' : '' ?>">🏆 Business Profiles</a>
      <a href="<?= base_url('admin/my-news') ?>" class="<?= ($activeMenu ?? '') === 'own_news' ? 'active' : '' ?>">✍️ My News</a>
      <a href="<?= base_url('admin/home-articles') ?>" class="<?= ($activeMenu ?? '') === 'home_articles' ? 'active' : '' ?>">📰 Home Articles</a>
      <a href="<?= base_url('admin/site-settings') ?>" class="<?= ($activeMenu ?? '') === 'site' ? 'active' : '' ?>">⚙️ Site Settings</a>
      <a href="<?= base_url('admin/regions') ?>" class="<?= ($activeMenu ?? '') === 'regions' ? 'active' : '' ?>">🌍 Country Tabs</a>
      <a href="<?= base_url('admin/pages') ?>" class="<?= ($activeMenu ?? '') === 'pages' ? 'active' : '' ?>">📄 Pages</a>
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

  <div class="admin-main">
    <div class="topbar">
      <button class="btn btn-outline-secondary btn-sm admin-menu-btn" id="adminMenuBtn" type="button" aria-controls="adminSidebar" aria-expanded="false">☰ Menu</button>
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
<script>
  (function () {
    var button = document.getElementById('adminMenuBtn');
    function setOpen(open) {
      document.body.classList.toggle('admin-menu-open', open);
      button.setAttribute('aria-expanded', open);
    }
    button.addEventListener('click', function (e) { e.stopPropagation(); setOpen(!document.body.classList.contains('admin-menu-open')); });
    document.addEventListener('click', function (e) { if (!e.target.closest('#adminSidebar')) setOpen(false); });
    document.addEventListener('keydown', function (e) { if (e.key === 'Escape') setOpen(false); });
  })();
</script>
<?= $this->renderSection('scripts') ?>
</body>
</html>
