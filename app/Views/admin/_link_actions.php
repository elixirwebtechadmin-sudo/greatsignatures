<?php
// "View" and "Page content" buttons for a menu or footer link.
// Expects $link, $label, $type ('footer_item' or 'nav_item'), $id
$url  = page_url($link);
$slug = preg_match('~^/([a-z0-9][a-z0-9_-]*)$~', (string) $link, $m) ? $m[1] : null;
$page = null;
$pages = new \App\Models\PageModel();
if ($slug && $pages->ready()) {
    $page = $pages->where('slug', $slug)->first();
}
// Links to news, profiles and other built-in pages have no editable text
$builtIn = $slug === null && $url !== '#' || preg_match('~^/(news|business-profiles|unique-profiles)(/|$)~', (string) $link);
?>
<?php if ($url !== '#'): ?><a href="<?= esc($url) ?>" target="_blank" class="btn btn-sm btn-outline-secondary">View</a><?php endif; ?>
<?php if ($page): ?>
  <a href="<?= base_url('admin/pages/' . $page['id'] . '/edit') ?>" class="btn btn-sm btn-outline-success">Page content</a>
<?php elseif (!$builtIn): ?>
  <a href="<?= base_url('admin/pages/create?' . http_build_query(['title' => $label, 'slug' => $slug ?: url_title((string) $label, '-', true), $type => $id])) ?>" class="btn btn-sm btn-outline-success">+ Page content</a>
<?php endif; ?>
