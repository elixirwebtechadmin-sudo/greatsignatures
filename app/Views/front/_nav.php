<?php // Shared nav menu partial. Expects $nav (tree from NavMenuModel::getTree()) ?>
<nav class="nav-menu" id="navMenu" aria-label="Main menu">
  <?php foreach ($nav as $item): ?>
    <?php
      $children = $item['children'] ?? [];
      $link     = page_url($item['link'] ?? null);
      // On phones the item itself only opens its submenu, so offer its page inside
      $needsOwnLink = $children && $link !== '#' && !in_array($item['link'], array_column($children, 'link'), true);
    ?>
    <div class="nav-item<?= $children ? ' has-children' : '' ?>">
      <a href="<?= esc($link) ?>"><?= esc($item['label']) ?></a>
      <?php if ($children): ?>
      <div class="dropdown-panel"<?= !empty($item['live']) ? ' data-live="' . esc($item['live'], 'attr') . '"' : '' ?>>
        <?php if ($needsOwnLink): ?>
          <a class="dd-item small-only" href="<?= esc($link) ?>"><span class="dd-icon">→</span><span class="dd-label">All <?= esc($item['label']) ?></span></a>
        <?php endif; ?>
        <?php foreach ($children as $child): ?>
          <a class="dd-item" href="<?= esc(page_url($child['link'] ?? null)) ?>"<?= !empty($child['external']) ? ' target="_blank" rel="noopener"' : '' ?>>
            <span class="dd-icon"><?= esc(($child['icon'] ?? '') ?: '•') ?></span>
            <span class="dd-label"><?= esc($child['label']) ?><?php if (!empty($child['badge_text'])): ?><span class="dd-badge"><?= esc($child['badge_text']) ?></span><?php endif; ?></span>
          </a>
        <?php endforeach; ?>
      </div>
      <?php endif; ?>
    </div>
  <?php endforeach; ?>
</nav>
