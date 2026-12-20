<?php // Shared nav menu partial. Expects $nav (tree from NavMenuModel::getTree()) ?>
<style>
  a.dd-item { color:inherit; }
  .dd-label { flex:1; min-width:0; overflow-wrap:anywhere; }
  /* keeps the dropdown open while the mouse crosses the gap above it */
  .dropdown-panel::after { content:''; position:absolute; top:-16px; left:0; right:0; height:16px; }
</style>
<nav class="nav-menu" id="navMenu">
  <?php foreach ($nav as $item): ?>
    <div class="nav-item">
      <a href="<?= esc(page_url($item['link'] ?? null)) ?>"><?= esc($item['label']) ?></a>
      <?php if (!empty($item['children'])): ?>
      <div class="dropdown-panel"<?= !empty($item['live']) ? ' data-live="' . esc($item['live'], 'attr') . '"' : '' ?>>
        <?php foreach ($item['children'] as $child): ?>
          <a class="dd-item" href="<?= esc(page_url($child['link'] ?? null)) ?>"<?= !empty($child['external']) ? ' target="_blank" rel="noopener"' : '' ?>>
            <div class="dd-icon"><?= esc(($child['icon'] ?? '') ?: '•') ?></div>
            <div class="dd-label">
              <?= esc($child['label']) ?>
              <?php if (!empty($child['badge_text'])): ?><span class="dd-badge"><?= esc($child['badge_text']) ?></span><?php endif; ?>
            </div>
          </a>
        <?php endforeach; ?>
      </div>
      <?php endif; ?>
    </div>
  <?php endforeach; ?>
</nav>
