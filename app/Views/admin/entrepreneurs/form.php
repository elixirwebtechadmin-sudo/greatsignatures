<?= $this->extend('admin/layout/main') ?>
<?= $this->section('content') ?>

<?php
$isEdit = !empty($entrepreneur);
$action = $isEdit ? '/admin/entrepreneurs/' . $entrepreneur['id'] . '/update' : '/admin/entrepreneurs/store';
$E = $entrepreneur ?? [];
$hiddenSections = \App\Libraries\ProfileSections::hidden($E);
$sigUrl = !empty($E['signature_image']) ? base_url($E['signature_image']) : null;
$photoUrl = $isEdit && $entrepreneur['photo'] ? (strpos($entrepreneur['photo'], 'http') === 0 ? $entrepreneur['photo'] : base_url($entrepreneur['photo'])) : null;
?>

<h5 class="mb-3"><?= $isEdit ? 'Edit' : 'Add' ?> Business Profile</h5>

<form action="<?= base_url($action) ?>" method="post" enctype="multipart/form-data">
  <?= csrf_field() ?>

  <div class="card-box mb-3 d-flex align-items-center gap-3" style="border-left:5px solid #198754;">
    <div class="form-check form-switch m-0">
      <input class="form-check-input" type="checkbox" role="switch" name="is_active" value="1" id="isActive" style="width:3em;height:1.5em;" <?= (!$isEdit || $entrepreneur['is_active']) ? 'checked' : '' ?>>
      <label class="form-check-label fw-bold ms-2" for="isActive" style="font-size:17px;">Visible on site</label>
    </div>
    <span class="text-muted small">Untick to hide this profile from visitors without deleting it.</span>
  </div>

  <div class="card-box mb-3">
    <h6 class="mb-1">Sections on the profile</h6>
    <div class="text-muted small mb-3">Switch a section off to hide it. Sections with nothing filled in are hidden anyway. They appear in this order.</div>
    <div class="row g-2">
      <?php foreach (\App\Libraries\ProfileSections::ALL as $key => $label): ?>
      <div class="col-sm-6 col-lg-4">
        <div class="form-check form-switch">
          <input class="form-check-input" type="checkbox" role="switch" name="sections[]" value="<?= $key ?>" id="sec_<?= $key ?>" <?= in_array($key, $hiddenSections, true) ? '' : 'checked' ?>>
          <label class="form-check-label fw-semibold" for="sec_<?= $key ?>"><?= esc($label) ?></label>
        </div>
      </div>
      <?php endforeach; ?>
    </div>
  </div>

  <div class="card-box mb-3">
    <h6 class="mb-3">Basic Info</h6>
    <div class="row g-3">
      <div class="col-md-6">
        <label class="form-label">Full Name *</label>
        <input type="text" name="name" class="form-control" required value="<?= esc($entrepreneur['name'] ?? '') ?>">
      </div>
      <div class="col-md-6">
        <label class="form-label">Profile link — leave blank to auto-generate</label>
        <input type="text" name="slug" class="form-control" value="<?= esc($entrepreneur['slug'] ?? '') ?>" placeholder="e.g. sumit">
        <div class="form-text">Opens at <?= esc(base_url()) ?><b><?= esc($entrepreneur['slug'] ?? 'sumit') ?></b></div>
      </div>
      <div class="col-md-6">
        <label class="form-label">Designation</label>
        <input type="text" name="designation" class="form-control" value="<?= esc($entrepreneur['designation'] ?? '') ?>" placeholder="Managing Director, Company Name">
      </div>
      <div class="col-md-6">
        <label class="form-label">Company Name</label>
        <input type="text" name="company_name" class="form-control" value="<?= esc($entrepreneur['company_name'] ?? '') ?>">
      </div>
      <div class="col-md-6">
        <label class="form-label">Profile Photo</label>
        <input type="file" name="photo" class="form-control" accept="image/*">
        <?php if ($photoUrl): ?><img src="<?= esc($photoUrl) ?>" class="mt-2" style="width:80px;height:80px;border-radius:50%;object-fit:cover;"><?php endif; ?>
        <?= view('admin/_image_picker', ['field' => 'photo', 'folder' => 'entrepreneurs', 'current' => $E['photo'] ?? '']) ?>
      </div>
      <div class="col-md-6">
        <label class="form-label">Signature photo (optional)</label>
        <input type="file" name="signature_image" class="form-control" accept="image/*">
        <div class="form-text">A photo of the real signature, best on a white or clear background. Without one, the name is written in a signature style.</div>
        <?php if ($sigUrl): ?>
          <img src="<?= esc($sigUrl) ?>" class="mt-2 border rounded p-1" style="max-height:60px;max-width:220px;background:#fff;" alt="Signature">
          <div class="form-check small mt-1"><input class="form-check-input" type="checkbox" name="signature_remove" value="1" id="sigRemove"><label class="form-check-label" for="sigRemove">Remove signature photo</label></div>
        <?php endif; ?>
      </div>
      <div class="col-md-3">
        <label class="form-label" for="dob">Date of Birth</label>
        <input type="date" name="dob" id="dob" class="form-control" min="1800-01-01" value="<?= esc($E['dob'] ?? '') ?>">
      </div>
      <div class="col-md-3">
        <label class="form-label" for="personalWebsite">Personal Website</label>
        <input type="text" name="personal_website" id="personalWebsite" class="form-control" placeholder="www.yourname.com" value="<?= esc($E['personal_website'] ?? '') ?>">
      </div>
      <div class="col-md-6">
        <label class="form-label">Education</label>
        <input type="text" name="education" class="form-control" value="<?= esc($entrepreneur['education'] ?? '') ?>">
      </div>
      <div class="col-md-4">
        <label class="form-label">Address</label>
        <input type="text" name="address" class="form-control" value="<?= esc($entrepreneur['address'] ?? '') ?>">
      </div>
      <div class="col-md-4">
        <label class="form-label">Phone</label>
        <input type="text" name="phone" class="form-control" value="<?= esc($entrepreneur['phone'] ?? '') ?>">
      </div>
      <div class="col-md-4">
        <label class="form-label">Email</label>
        <input type="email" name="email" class="form-control" value="<?= esc($entrepreneur['email'] ?? '') ?>">
      </div>
      <div class="col-12">
        <label class="form-label">Motto / Quote (shown large, signed with the name)</label>
        <textarea name="motto" class="form-control" rows="2"><?= esc($entrepreneur['motto'] ?? '') ?></textarea>
      </div>
      <div class="col-12">
        <label class="form-label">Bio</label>
        <textarea name="description" class="form-control" rows="4"><?= esc($entrepreneur['description'] ?? '') ?></textarea>
      </div>
      <div class="col-md-3">
        <label class="form-label">Sort Order</label>
        <input type="number" name="sort_order" class="form-control" value="<?= esc($entrepreneur['sort_order'] ?? 0) ?>">
      </div>
    </div>
  </div>

  <div class="card-box mb-3">
    <h6 class="mb-3">Company Details</h6>
    <div class="row g-3">
      <div class="col-md-6">
        <label class="form-label">Industry / Sector</label>
        <input type="text" name="company_industry" class="form-control" value="<?= esc($entrepreneur['company_industry'] ?? '') ?>">
      </div>
      <div class="col-md-6">
        <label class="form-label">Founded (Year)</label>
        <input type="text" name="company_founded" class="form-control" value="<?= esc($entrepreneur['company_founded'] ?? '') ?>">
      </div>
      <div class="col-md-6">
        <label class="form-label">Headquarters</label>
        <input type="text" name="company_hq" class="form-control" value="<?= esc($entrepreneur['company_hq'] ?? '') ?>">
      </div>
      <div class="col-md-6">
        <label class="form-label">Website</label>
        <input type="text" name="company_website" class="form-control" value="<?= esc($entrepreneur['company_website'] ?? '') ?>">
      </div>
    </div>
  </div>

  <!-- ACHIEVEMENTS -->
  <div class="card-box mb-3">
    <div class="d-flex justify-content-between align-items-center mb-3">
      <h6 class="m-0">Achievements</h6>
      <button type="button" class="btn btn-sm btn-outline-primary" onclick="addRow('achievements')">+ Add</button>
    </div>
    <div id="achievements-rows">
      <?php foreach ($achievements as $a): ?>
      <div class="repeat-row row g-2">
        <button type="button" class="btn btn-sm btn-outline-danger repeat-remove" onclick="this.closest('.repeat-row').remove()">✕</button>
        <div class="col-md-2"><label class="form-label small">Badge (e.g. 01)</label><input type="text" name="achievement_badge[]" class="form-control" value="<?= esc($a['badge_label']) ?>"></div>
        <div class="col-md-4"><label class="form-label small">Title</label><input type="text" name="achievement_title[]" class="form-control" value="<?= esc($a['title']) ?>"></div>
        <div class="col-md-6"><label class="form-label small">Description</label><input type="text" name="achievement_description[]" class="form-control" value="<?= esc($a['description']) ?>"></div>
      </div>
      <?php endforeach; ?>
    </div>
    <template id="achievements-template">
      <div class="repeat-row row g-2">
        <button type="button" class="btn btn-sm btn-outline-danger repeat-remove" onclick="this.closest('.repeat-row').remove()">✕</button>
        <div class="col-md-2"><label class="form-label small">Badge (e.g. 01)</label><input type="text" name="achievement_badge[]" class="form-control"></div>
        <div class="col-md-4"><label class="form-label small">Title</label><input type="text" name="achievement_title[]" class="form-control"></div>
        <div class="col-md-6"><label class="form-label small">Description</label><input type="text" name="achievement_description[]" class="form-control"></div>
      </div>
    </template>
  </div>

  <!-- AWARDS -->
  <div class="card-box mb-3">
    <div class="d-flex justify-content-between align-items-center mb-3">
      <h6 class="m-0">Awards and Recognitions</h6>
      <button type="button" class="btn btn-sm btn-outline-primary" onclick="addRow('awards')">+ Add</button>
    </div>
    <div id="awards-rows">
      <?php foreach ($awards as $a): ?>
      <div class="repeat-row row g-2">
        <button type="button" class="btn btn-sm btn-outline-danger repeat-remove" onclick="this.closest('.repeat-row').remove()">✕</button>
        <div class="col-md-2"><label class="form-label small">Icon</label><input type="text" name="award_icon[]" class="form-control" value="<?= esc($a['icon']) ?>"></div>
        <div class="col-md-5"><label class="form-label small">Award Name — Year</label><input type="text" name="award_name[]" class="form-control" value="<?= esc($a['name']) ?>"></div>
        <div class="col-md-5"><label class="form-label small">Organization</label><input type="text" name="award_organization[]" class="form-control" value="<?= esc($a['organization']) ?>"></div>
      </div>
      <?php endforeach; ?>
    </div>
    <template id="awards-template">
      <div class="repeat-row row g-2">
        <button type="button" class="btn btn-sm btn-outline-danger repeat-remove" onclick="this.closest('.repeat-row').remove()">✕</button>
        <div class="col-md-2"><label class="form-label small">Icon</label><input type="text" name="award_icon[]" class="form-control" value="🏆"></div>
        <div class="col-md-5"><label class="form-label small">Award Name — Year</label><input type="text" name="award_name[]" class="form-control"></div>
        <div class="col-md-5"><label class="form-label small">Organization</label><input type="text" name="award_organization[]" class="form-control"></div>
      </div>
    </template>
  </div>

  <!-- GREAT SIGNATURE, MESSAGE -->
  <div class="card-box mb-3">
    <div class="row g-3">
      <div class="col-md-6">
        <label class="form-label fw-semibold" for="greatSignature">Great Signature for the World</label>
        <textarea name="great_signature" id="greatSignature" class="form-control" rows="4" placeholder="What this person has given the world"><?= esc($E['great_signature'] ?? '') ?></textarea>
      </div>
      <div class="col-md-6">
        <label class="form-label fw-semibold" for="message">Message</label>
        <textarea name="message" id="message" class="form-control" rows="4" placeholder="A message from this person to readers"><?= esc($E['message'] ?? '') ?></textarea>
      </div>
    </div>
  </div>

  <!-- SOCIAL -->
  <div class="card-box mb-3">
    <h6 class="mb-3">Social Media Pages</h6>
    <div class="row g-3">
      <?php foreach (\App\Libraries\ProfileSections::SOCIAL as $field => $label): ?>
      <div class="col-md-4">
        <label class="form-label" for="s_<?= $field ?>"><?= $label ?></label>
        <input type="text" name="<?= $field ?>" id="s_<?= $field ?>" class="form-control" placeholder="Link to the <?= $label ?> page" value="<?= esc($E[$field] ?? '') ?>">
      </div>
      <?php endforeach; ?>
    </div>
  </div>

  <!-- GALLERY -->
  <div class="card-box mb-3">
    <h6 class="mb-3">Gallery</h6>
    <div class="row g-2 mb-2">
      <?php foreach ($gallery as $g): ?>
      <div class="col-auto text-center">
        <img src="<?= esc(strpos($g['image'],'http')===0 ? $g['image'] : base_url($g['image'])) ?>" class="mb-1" style="width:90px;height:70px;object-fit:cover;border-radius:6px;">
        <div class="form-check small">
          <input class="form-check-input" type="checkbox" name="gallery_existing[]" value="<?= esc($g['image']) ?>" checked>
          <label class="form-check-label">keep</label>
        </div>
      </div>
      <?php endforeach; ?>
    </div>
    <label class="form-label">Add new gallery images</label>
    <input type="file" name="gallery_new[]" class="form-control" accept="image/*" multiple>
    <div class="form-text">Uncheck "keep" above to remove an existing image; select new files here to add more.</div>
  </div>

  <!-- FAMILY -->
  <div class="card-box mb-3">
    <div class="d-flex justify-content-between align-items-center mb-3">
      <h6 class="m-0">Family</h6>
      <button type="button" class="btn btn-sm btn-outline-primary" onclick="addRow('family')">+ Add</button>
    </div>
    <div class="row g-3 mb-3">
      <div class="col-md-4">
        <div class="form-label">Photo shape (shown in a frame)</div>
        <?php foreach (['round' => 'Round', 'square' => 'Square'] as $v => $l): ?>
        <div class="form-check form-check-inline">
          <input class="form-check-input" type="radio" name="family_shape" value="<?= $v ?>" id="fs_<?= $v ?>" <?= ($E['family_shape'] ?? 'round') === $v ? 'checked' : '' ?>>
          <label class="form-check-label" for="fs_<?= $v ?>"><?= $l ?></label>
        </div>
        <?php endforeach; ?>
      </div>
      <div class="col-md-8">
        <label class="form-label" for="familyNote">Write-up about the family</label>
        <textarea name="family_note" id="familyNote" class="form-control" rows="3"><?= esc($E['family_note'] ?? '') ?></textarea>
      </div>
    </div>
    <div id="family-rows">
      <?php foreach ($family as $f): ?>
      <div class="repeat-row row g-2 align-items-center">
        <button type="button" class="btn btn-sm btn-outline-danger repeat-remove" onclick="this.closest('.repeat-row').remove()">✕</button>
        <div class="col-md-2">
          <?php if ($f['photo']): ?><img src="<?= esc(strpos($f['photo'],'http')===0 ? $f['photo'] : base_url($f['photo'])) ?>" style="width:50px;height:50px;border-radius:50%;object-fit:cover;"><?php endif; ?>
          <input type="hidden" name="family_existing_photo[]" value="<?= esc($f['photo']) ?>">
          <input type="file" name="family_photo[]" class="form-control form-control-sm mt-1" accept="image/*">
        </div>
        <div class="col-md-5"><label class="form-label small">Name</label><input type="text" name="family_name[]" class="form-control" value="<?= esc($f['name']) ?>"></div>
        <div class="col-md-4"><label class="form-label small">Relation</label><input type="text" name="family_relation[]" class="form-control" value="<?= esc($f['relation']) ?>" placeholder="Spouse / Son / Daughter / Parent"></div>
      </div>
      <?php endforeach; ?>
    </div>
    <template id="family-template">
      <div class="repeat-row row g-2 align-items-center">
        <button type="button" class="btn btn-sm btn-outline-danger repeat-remove" onclick="this.closest('.repeat-row').remove()">✕</button>
        <div class="col-md-2">
          <input type="hidden" name="family_existing_photo[]" value="">
          <input type="file" name="family_photo[]" class="form-control form-control-sm" accept="image/*">
        </div>
        <div class="col-md-5"><label class="form-label small">Name</label><input type="text" name="family_name[]" class="form-control"></div>
        <div class="col-md-4"><label class="form-label small">Relation</label><input type="text" name="family_relation[]" class="form-control" placeholder="Spouse / Son / Daughter / Parent"></div>
      </div>
    </template>
  </div>

  <!-- SPECIAL MOMENTS -->
  <div class="card-box mb-3">
    <div class="d-flex justify-content-between align-items-center mb-3">
      <h6 class="m-0">Moments of Life</h6>
      <button type="button" class="btn btn-sm btn-outline-primary" onclick="addRow('moments')">+ Add</button>
    </div>
    <div id="moments-rows">
      <?php foreach ($moments as $m): ?>
      <div class="repeat-row row g-2 align-items-center">
        <button type="button" class="btn btn-sm btn-outline-danger repeat-remove" onclick="this.closest('.repeat-row').remove()">✕</button>
        <div class="col-md-3">
          <?php if ($m['image']): ?><img src="<?= esc(strpos($m['image'],'http')===0 ? $m['image'] : base_url($m['image'])) ?>" style="width:90px;height:60px;object-fit:cover;border-radius:6px;"><?php endif; ?>
          <input type="hidden" name="moment_existing_image[]" value="<?= esc($m['image']) ?>">
          <input type="file" name="moment_image[]" class="form-control form-control-sm mt-1" accept="image/*">
        </div>
        <div class="col-md-9"><label class="form-label small">Caption</label><input type="text" name="moment_caption[]" class="form-control" value="<?= esc($m['caption']) ?>"></div>
      </div>
      <?php endforeach; ?>
    </div>
    <template id="moments-template">
      <div class="repeat-row row g-2 align-items-center">
        <button type="button" class="btn btn-sm btn-outline-danger repeat-remove" onclick="this.closest('.repeat-row').remove()">✕</button>
        <div class="col-md-3">
          <input type="hidden" name="moment_existing_image[]" value="">
          <input type="file" name="moment_image[]" class="form-control form-control-sm" accept="image/*">
        </div>
        <div class="col-md-9"><label class="form-label small">Caption</label><input type="text" name="moment_caption[]" class="form-control"></div>
      </div>
    </template>
  </div>

  <div class="mb-5">
    <button type="submit" class="btn btn-primary">Save Profile</button>
    <a href="<?= base_url('admin/entrepreneurs') ?>" class="btn btn-outline-secondary">Cancel</a>
  </div>
</form>

<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
function addRow(section) {
  const tpl = document.getElementById(section + '-template');
  const container = document.getElementById(section + '-rows');
  container.appendChild(tpl.content.cloneNode(true));
}
</script>
<?= $this->endSection() ?>
