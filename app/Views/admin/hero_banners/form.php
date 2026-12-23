<?= $this->extend('admin/layout/main') ?>
<?= $this->section('content') ?>

<?php
$isEdit = !empty($banner);
$action = $isEdit ? '/admin/hero-banners/' . $banner['id'] . '/update' : '/admin/hero-banners/store';
$bgUrl  = $isEdit && !empty($banner['background_image']) ? (strpos($banner['background_image'],'http')===0 ? $banner['background_image'] : base_url($banner['background_image'])) : null;
$imgUrl = $isEdit && !empty($banner['image']) ? (strpos($banner['image'],'http')===0 ? $banner['image'] : base_url($banner['image'])) : null;
?>

<h5 class="mb-3"><?= $isEdit ? 'Edit' : 'Add' ?> Main Banner</h5>

<form action="<?= base_url($action) ?>" method="post" enctype="multipart/form-data">
  <?= csrf_field() ?>

  <div class="row g-3">

    <!-- LEFT: text content -->
    <div class="col-lg-7">
      <div class="card-box mb-3">
        <h6 class="mb-3">Content</h6>
        <div class="row g-3">
          <div class="col-md-6">
            <label class="form-label">Tag (small italic line above headline)</label>
            <input type="text" name="tag" class="form-control" value="<?= esc($banner['tag'] ?? '') ?>" placeholder="e.g. Believe in your dreams">
          </div>
          <div class="col-md-6">
            <label class="form-label">Hashtag</label>
            <input type="text" name="hashtag" class="form-control" value="<?= esc($banner['hashtag'] ?? '') ?>" placeholder="#StayAheadOfMarkets">
          </div>
          <div class="col-12">
            <label class="form-label">Headline *</label>
            <textarea name="headline" class="form-control" rows="2" required><?= esc($banner['headline'] ?? '') ?></textarea>
          </div>
          <div class="col-md-6">
            <label class="form-label">Stat 1</label>
            <input type="text" name="stat1" class="form-control" value="<?= esc($banner['stat1'] ?? '') ?>" placeholder="50+ Countries Covered">
          </div>
          <div class="col-md-6">
            <label class="form-label">Stat 2</label>
            <input type="text" name="stat2" class="form-control" value="<?= esc($banner['stat2'] ?? '') ?>" placeholder="2M+ Monthly Readers">
          </div>
          <div class="col-md-6">
            <label class="form-label">CTA Button Text</label>
            <input type="text" name="cta_text" class="form-control" value="<?= esc($banner['cta_text'] ?? 'Know more') ?>">
          </div>
          <div class="col-md-6">
            <label class="form-label">CTA Button Link</label>
            <input type="text" name="cta_link" class="form-control" value="<?= esc($banner['cta_link'] ?? '#') ?>">
          </div>
          <div class="col-12">
            <label class="form-label">Footnote (small print at bottom)</label>
            <textarea name="footnote" class="form-control" rows="2"><?= esc($banner['footnote'] ?? '') ?></textarea>
          </div>
        </div>
      </div>

      <div class="card-box">
        <h6 class="mb-3">Featured Badge Card (floats over the illustration)</h6>
        <div class="row g-3">
          <div class="col-md-4">
            <label class="form-label">Eyebrow</label>
            <input type="text" name="badge_eyebrow" class="form-control" value="<?= esc($banner['badge_eyebrow'] ?? '') ?>" placeholder="Featured Report">
          </div>
          <div class="col-md-4">
            <label class="form-label">Name (red, bold)</label>
            <input type="text" name="badge_name2" class="form-control" value="<?= esc($banner['badge_name2'] ?? '') ?>" placeholder="Global Markets">
          </div>
          <div class="col-md-4">
            <label class="form-label">Name 2 (navy, bold)</label>
            <input type="text" name="badge_name" class="form-control" value="<?= esc($banner['badge_name'] ?? '') ?>" placeholder="Weekly Outlook">
          </div>
        </div>
      </div>
    </div>

    <!-- RIGHT: images + status -->
    <div class="col-lg-5">
      <div class="card-box mb-3">
        <label class="form-label">Background Image <?= $isEdit ? '' : '*' ?></label>
        <div class="form-text mb-2">Wide photo across the top of the homepage (at least 1600 × 500 pixels). The Tag text is shown over it.</div>
        <input type="file" name="background_image" class="form-control" accept="image/*">
        <?= view('admin/_image_picker', ['field' => 'background_image', 'folder' => 'hero', 'current' => $banner['background_image'] ?? '']) ?>
        <?php if ($bgUrl): ?>
          <img src="<?= esc($bgUrl) ?>" class="mt-2" style="width:100%;height:140px;object-fit:cover;border-radius:8px;">
        <?php endif; ?>
      </div>

      <div class="card-box mb-3">
        <label class="form-label">Illustration / Icon Image</label>
        <div class="form-text mb-2">The smaller graphic shown on the right side of the slide (e.g. shield icon, product photo).</div>
        <input type="file" name="image" class="form-control" accept="image/*">
        <?= view('admin/_image_picker', ['field' => 'image', 'folder' => 'hero', 'current' => $banner['image'] ?? '']) ?>
        <?php if ($imgUrl): ?>
          <img src="<?= esc($imgUrl) ?>" class="mt-2" style="width:160px;height:160px;object-fit:cover;border-radius:8px;">
        <?php endif; ?>
      </div>

      <div class="card-box">
        <div class="row g-3">
          <div class="col-md-6">
            <label class="form-label">Sort Order</label>
            <input type="number" name="sort_order" class="form-control" value="<?= esc($banner['sort_order'] ?? 0) ?>">
            <div class="form-text">Lower number shows first in the carousel.</div>
          </div>
          <div class="col-md-6 d-flex align-items-center">
            <div class="form-check mt-4">
              <input class="form-check-input" type="checkbox" name="is_active" value="1" id="isActive" <?= (!$isEdit || $banner['is_active']) ? 'checked' : '' ?>>
              <label class="form-check-label" for="isActive">Active (visible on homepage)</label>
            </div>
          </div>
        </div>
      </div>
    </div>

  </div>

  <div class="mt-3">
    <button class="btn btn-primary"><?= $isEdit ? 'Update' : 'Save' ?> Main Banner</button>
    <a href="<?= base_url('admin/hero-banners') ?>" class="btn btn-outline-secondary">Cancel</a>
  </div>
</form>

<?= $this->endSection() ?>
