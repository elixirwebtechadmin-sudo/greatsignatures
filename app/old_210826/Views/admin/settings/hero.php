<?= $this->extend('admin/layout/main') ?>
<?= $this->section('content') ?>
<?php $imgUrl = !empty($hero['image']) ? (strpos($hero['image'],'http')===0 ? $hero['image'] : base_url($hero['image'])) : null; ?>

<ul class="nav nav-tabs mb-3">
  <li class="nav-item"><a class="nav-link active" href="/admin/settings/hero">Hero Banner</a></li>
  <li class="nav-item"><a class="nav-link" href="/admin/settings/promo">Promo Strip</a></li>
  <li class="nav-item"><a class="nav-link" href="/admin/settings/call-widget">Call Widget</a></li>
</ul>

<form action="/admin/settings/hero/update" method="post" enctype="multipart/form-data">
  <?= csrf_field() ?>
  <div class="card-box">
    <h6 class="mb-3">Homepage Hero Banner</h6>
    <div class="row g-3">
      <div class="col-md-6">
        <label class="form-label">Tag line (italic, small)</label>
        <input type="text" name="tag" class="form-control" value="<?= esc($hero['tag'] ?? '') ?>">
      </div>
      <div class="col-md-6">
        <label class="form-label">Hashtag</label>
        <input type="text" name="hashtag" class="form-control" value="<?= esc($hero['hashtag'] ?? '') ?>">
      </div>
      <div class="col-12">
        <label class="form-label">Headline</label>
        <textarea name="headline" class="form-control" rows="2"><?= esc($hero['headline'] ?? '') ?></textarea>
      </div>
      <div class="col-md-6">
        <label class="form-label">Stat 1</label>
        <input type="text" name="stat1" class="form-control" value="<?= esc($hero['stat1'] ?? '') ?>">
      </div>
      <div class="col-md-6">
        <label class="form-label">Stat 2</label>
        <input type="text" name="stat2" class="form-control" value="<?= esc($hero['stat2'] ?? '') ?>">
      </div>
      <div class="col-md-6">
        <label class="form-label">CTA Button Text</label>
        <input type="text" name="cta_text" class="form-control" value="<?= esc($hero['cta_text'] ?? '') ?>">
      </div>
      <div class="col-md-6">
        <label class="form-label">CTA Button Link</label>
        <input type="text" name="cta_link" class="form-control" value="<?= esc($hero['cta_link'] ?? '') ?>">
      </div>
      <div class="col-12">
        <label class="form-label">Footnote (small text)</label>
        <input type="text" name="footnote" class="form-control" value="<?= esc($hero['footnote'] ?? '') ?>">
      </div>
      <div class="col-md-6">
        <label class="form-label">Hero Image</label>
        <input type="file" name="image" class="form-control" accept="image/*">
        <?php if ($imgUrl): ?><img src="<?= esc($imgUrl) ?>" class="mt-2" style="width:160px;border-radius:8px;"><?php endif; ?>
      </div>
      <div class="col-md-2">
        <label class="form-label">Badge Eyebrow</label>
        <input type="text" name="badge_eyebrow" class="form-control" value="<?= esc($hero['badge_eyebrow'] ?? '') ?>">
      </div>
      <div class="col-md-2">
        <label class="form-label">Badge Name 1</label>
        <input type="text" name="badge_name" class="form-control" value="<?= esc($hero['badge_name'] ?? '') ?>">
      </div>
      <div class="col-md-2">
        <label class="form-label">Badge Name 2</label>
        <input type="text" name="badge_name2" class="form-control" value="<?= esc($hero['badge_name2'] ?? '') ?>">
      </div>
      <div class="col-12">
        <div class="form-check">
          <input class="form-check-input" type="checkbox" name="is_active" value="1" id="isActive" <?= (!isset($hero['is_active']) || $hero['is_active']) ? 'checked' : '' ?>>
          <label class="form-check-label" for="isActive">Show hero banner</label>
        </div>
      </div>
    </div>
  </div>
  <div class="mt-3"><button class="btn btn-primary">Save Hero Banner</button></div>
</form>

<?= $this->endSection() ?>
