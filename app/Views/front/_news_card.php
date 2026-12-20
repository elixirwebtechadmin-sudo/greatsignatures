<?php // One news card. Expects $a (row from news_feed)
$url = base_url(\App\Models\NewsFeedModel::articlePath($a)); ?>
<div class="card">
  <?php if (!empty($a['image_url'])): ?><a class="img-wrap" style="display:block" href="<?= $url ?>" tabindex="-1" aria-hidden="true"><img src="<?= esc(page_url($a['image_url'])) ?>" alt="" loading="lazy"></a><?php endif; ?>
  <div class="card-body">
    <div class="meta"><?= esc($a['source']) ?> · <?= esc(date('d M Y', strtotime($a['pub_date']))) ?></div>
    <h3><a href="<?= $url ?>"><?= esc($a['title']) ?></a></h3>
    <p><?= esc($a['description']) ?></p>
    <a class="read-more" href="<?= $url ?>">Read More</a>
  </div>
</div>
