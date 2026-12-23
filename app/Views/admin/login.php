<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Admin Login</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
  body { background:linear-gradient(135deg,#0b1440,#152363); min-height:100vh; display:flex; align-items:center; justify-content:center; }
  .login-card { background:#fff; border-radius:14px; padding:36px; width:360px; box-shadow:0 20px 50px rgba(0,0,0,.3); }
</style>
</head>
<body>
  <div class="login-card">
    <h4 class="mb-1" style="color:#0b1440;">Admin Login</h4>
    <p class="text-muted small mb-4"><?= esc(\App\Libraries\SiteInfo::get('site_name')) ?></p>

    <?php if (session()->getFlashdata('error')): ?>
      <div class="alert alert-danger py-2"><?= esc(session()->getFlashdata('error')) ?></div>
    <?php endif; ?>

    <form method="post" action="<?= base_url('admin/login') ?>">
      <?= csrf_field() ?>
      <div class="mb-3">
        <label class="form-label">Email</label>
        <input type="email" name="email" class="form-control" required value="<?= esc(old('email')) ?>">
      </div>
      <div class="mb-3">
        <label class="form-label">Password</label>
        <input type="password" name="password" class="form-control" required>
      </div>
      <button class="btn btn-dark w-100" type="submit">Log in</button>
    </form>
  </div>
</body>
</html>
