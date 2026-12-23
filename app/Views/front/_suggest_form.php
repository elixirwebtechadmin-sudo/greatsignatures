<?php
// "Suggest a Profile, Get Paid" form. Used on every profile page and on /suggest-a-profile.
// Optional: $profileId (the profile it was sent from), $returnTo ('page' for /suggest-a-profile)
$profileId = (int) ($profileId ?? 0);
$sgSent  = session()->getFlashdata('enquiry_sent') === 'suggest';
$sgError = session()->getFlashdata('enquiry_error');
$sgError = ($sgError['kind'] ?? '') === 'suggest' ? $sgError['text'] : null;
$sgOld   = static fn (string $f) => $sgError !== null ? esc((string) old($f), 'attr') : '';
?>
<style>
  .sg { background:#0b1440; color:#fff; padding:56px 0 64px; font-family:'Inter', Arial, sans-serif; }
  .sg-in { max-width:980px; margin:0 auto; padding:0 20px; }
  .sg h2 { color:#fff; font:800 clamp(28px, 3.6vw, 42px)/1.2 'Playfair Display', Georgia, serif; margin:0; }
  .sg-pay { display:inline-block; margin:18px 0 30px; background:#f5c400; color:#0b1440; font-weight:800; font-size:18px; padding:8px 16px; border-radius:4px; }
  .sg-form { display:grid; grid-template-columns:repeat(2, minmax(0,1fr)); gap:16px 18px; }
  .sg-form label { display:block; font-size:14px; font-weight:600; color:#fff; margin-bottom:6px; }
  .sg-form label i { color:#ffb3b3; font-style:normal; }
  .sg-form input, .sg-form textarea { box-sizing:border-box; width:100%; font:400 16px/1.4 'Inter', Arial, sans-serif; padding:12px 14px; border:1px solid #fff; border-radius:4px; background:#fff; color:#22263a; }
  .sg-form input:focus, .sg-form textarea:focus { outline:3px solid rgba(245,196,0,.6); }
  .sg-form .is-wide { grid-column:1 / -1; }
  .sg-form textarea { min-height:110px; resize:vertical; }
  .sg-hp { position:absolute; left:-9999px; width:1px; height:1px; overflow:hidden; }
  .sg-send { justify-self:start; font:700 16px/1 'Inter', Arial, sans-serif; padding:15px 34px; border:0; border-radius:4px; background:#1e9e3e; color:#fff; cursor:pointer; }
  .sg-send:hover { background:#17812f; }
  .sg-note { grid-column:1 / -1; margin:0; padding:14px 16px; border-radius:4px; font-size:16px; line-height:1.5; }
  .sg-note.is-ok { background:#e5f6e9; border:1px solid #1e9e3e; color:#0f5323; }
  .sg-note.is-bad { background:#fdeaea; border:1px solid #c81212; color:#7a0b0b; }
  @media (max-width:760px) { .sg-form { grid-template-columns:minmax(0,1fr); } }
</style>
<section class="sg" id="suggest">
  <div class="sg-in">
    <h2>Do you think someone you know is eligible to appear on this platform?</h2>
    <span class="sg-pay">Suggest a Profile, Get Paid</span>
    <form class="sg-form" action="<?= base_url('enquiry') ?>" method="post">
      <?= csrf_field() ?>
      <input type="hidden" name="kind" value="suggest">
      <input type="hidden" name="profile" value="<?= $profileId ?>">
      <?php if (($returnTo ?? '') === 'page'): ?><input type="hidden" name="return" value="page"><?php endif; ?>
      <div class="sg-hp" aria-hidden="true"><label>Leave empty <input type="text" name="website_url" tabindex="-1" autocomplete="off"></label></div>
      <?php if ($sgSent): ?><p class="sg-note is-ok" role="status">Thank you for your suggestion. We have received it and will contact you soon.</p><?php endif; ?>
      <?php if ($sgError !== null): ?><p class="sg-note is-bad" role="alert"><?= esc($sgError) ?></p><?php endif; ?>
      <div><label for="sgName">Your Name <i>*</i></label><input id="sgName" name="name" required maxlength="120" autocomplete="name" value="<?= $sgOld('name') ?>"></div>
      <div><label for="sgMobile">Your Mobile <i>*</i></label><input id="sgMobile" name="mobile" type="tel" required maxlength="30" autocomplete="tel" value="<?= $sgOld('mobile') ?>"></div>
      <div class="is-wide"><label for="sgEmail">Your Email</label><input id="sgEmail" name="email" type="email" maxlength="191" autocomplete="email" value="<?= $sgOld('email') ?>"></div>
      <div><label for="sgPName">Suggesting Person Name</label><input id="sgPName" name="suggest_name" maxlength="120" value="<?= $sgOld('suggest_name') ?>"></div>
      <div><label for="sgPMobile">Suggesting Person Mobile Number <i>*</i></label><input id="sgPMobile" name="suggest_mobile" type="tel" required maxlength="30" value="<?= $sgOld('suggest_mobile') ?>"></div>
      <div><label for="sgPEmail">Suggesting Person Email</label><input id="sgPEmail" name="suggest_email" type="email" maxlength="191" value="<?= $sgOld('suggest_email') ?>"></div>
      <div><label for="sgCompany">Company</label><input id="sgCompany" name="company" maxlength="191" value="<?= $sgOld('company') ?>"></div>
      <div class="is-wide"><label for="sgRemark">Remark</label><textarea id="sgRemark" name="message" maxlength="3000"><?= $sgError !== null ? esc((string) old('message')) : '' ?></textarea></div>
      <button class="sg-send" type="submit">Send</button>
    </form>
  </div>
</section>
