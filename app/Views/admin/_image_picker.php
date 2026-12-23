<?php
// Lets the admin pick a photo uploaded before instead of uploading again.
// Expects $field (form field name), $folder (uploads folder), $current (path in use)
$photos = \App\Libraries\AdminUpload::library($folder);
if (!$photos) {
    return;
}
?>
<details class="mt-2 image-picker">
  <summary class="small text-primary" style="cursor:pointer;">Or choose a photo used before (<?= count($photos) ?>)</summary>
  <div class="d-flex flex-wrap gap-2 mt-2" style="max-height:260px;overflow:auto;">
    <label class="border rounded p-1 small d-flex align-items-center" style="cursor:pointer;">
      <input type="radio" name="<?= esc($field, 'attr') ?>_existing" value="" class="me-1" checked> Keep as it is
    </label>
    <?php foreach ($photos as $p): ?>
    <label class="border rounded p-1" style="cursor:pointer;<?= $p === ($current ?? '') ? 'border-color:#0d6efd!important;border-width:2px!important;' : '' ?>" title="<?= esc(basename($p), 'attr') ?>">
      <input type="radio" name="<?= esc($field, 'attr') ?>_existing" value="<?= esc($p, 'attr') ?>" class="d-block mx-auto mb-1">
      <img src="<?= esc(page_url($p)) ?>" alt="" loading="lazy" style="width:96px;height:64px;object-fit:cover;border-radius:4px;">
    </label>
    <?php endforeach; ?>
  </div>
</details>
