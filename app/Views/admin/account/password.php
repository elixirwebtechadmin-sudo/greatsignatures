<?= $this->extend('admin/layout/main') ?>
<?= $this->section('content') ?>

<h5 class="mb-3">Change Password</h5>

<form action="<?= base_url('admin/account/password/update') ?>" method="post" style="max-width:480px;">
  <?= csrf_field() ?>
  <div class="card-box">
    <div class="mb-3">
      <label class="form-label" for="current">Current password</label>
      <input type="password" id="current" name="current_password" class="form-control" required autocomplete="current-password">
    </div>
    <div class="mb-3">
      <label class="form-label" for="new">New password</label>
      <input type="password" id="new" name="new_password" class="form-control" required minlength="10" autocomplete="new-password">
      <div class="form-text">At least 10 characters. A few unrelated words make a strong, easy-to-remember password.</div>
    </div>
    <div>
      <label class="form-label" for="repeat">New password again</label>
      <input type="password" id="repeat" name="repeat_password" class="form-control" required minlength="10" autocomplete="new-password">
    </div>
  </div>
  <button class="btn btn-primary mt-3">Change Password</button>
</form>

<?= $this->endSection() ?>
