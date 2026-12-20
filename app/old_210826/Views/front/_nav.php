<?php // Shared nav menu partial. Expects $nav (tree from NavMenuModel::getTree()) ?>
<nav class="nav-menu" id="navMenu">
  <?php foreach ($nav as $item): ?>
    <div class="nav-item">
      <a href="<?= esc($item['link']) ?>"><?= esc($item['label']) ?></a>
      <?php if (!empty($item['children'])): ?>
      <div class="dropdown-panel">
        <?php foreach ($item['children'] as $child): ?>
          <div class="dd-item">
            <div class="dd-icon"><?= esc($child['icon'] ?: '•') ?></div>
            <div class="dd-label">
              <?= esc($child['label']) ?>
              <?php if (!empty($child['badge_text'])): ?><span class="dd-badge"><?= esc($child['badge_text']) ?></span><?php endif; ?>
            </div>
          </div>
        <?php endforeach; ?>
      </div>
      <?php endif; ?>
    </div>
  <?php endforeach; ?>
</nav>
