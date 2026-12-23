<?php

namespace App\Models;

use CodeIgniter\Model;

class NavMenuModel extends Model
{
    protected $table         = 'nav_menu';
    protected $primaryKey    = 'id';
    protected $useTimestamps = true;
    protected $allowedFields = ['parent_id', 'feed_source_id', 'label', 'link', 'icon', 'badge_text', 'is_active', 'sort_order'];

    /** All top-level items with their active children nested, ready for the navbar view */
    public function getTree(): array
    {
        $feedModel = new FeedSourceModel();
        $feeds = array_column($feedModel->findAll(), null, 'id');

        $all = $this->where('is_active', 1)->orderBy('sort_order', 'ASC')->findAll();

        $resolveLabel = function ($row) use ($feeds) {
            if (!empty($row['feed_source_id']) && isset($feeds[$row['feed_source_id']])) {
                return $feeds[$row['feed_source_id']]['category']; // stays in sync with feed name automatically
            }
            return $row['label'];
        };

        $byParent = [];
        foreach ($all as $row) {
            $row['label'] = $resolveLabel($row);
            $byParent[$row['parent_id'] ?? 0][] = $row;
        }

        $build = function ($parentId) use (&$build, $byParent) {
            $items = $byParent[$parentId] ?? [];
            foreach ($items as &$item) {
                $item['children'] = $build($item['id']);
            }
            return $items;
        };

        return $this->addFeeds($build(0), $feeds, array_column($all, 'feed_source_id'));
    }

    /**
     * Connects the menu to the news feeds:
     *  - an item linked to a feed opens that feed's page, and if it is a
     *    top-level item its dropdown shows the latest headlines
     *  - active feeds that are not in the menu yet are listed under "News",
     *    followed by the latest headlines
     */
    private function addFeeds(array $tree, array $feeds, array $linkedIds): array
    {
        $news = new NewsFeedModel();

        foreach ($tree as &$item) {
            foreach ($item['children'] as &$child) {
                $child = $this->linkToFeed($child, $feeds);
            }
            unset($child);

            $feed = $feeds[$item['feed_source_id'] ?? 0] ?? null;
            if (!$feed || !$feed['is_active']) {
                continue;
            }
            $item = $this->linkToFeed($item, $feeds);
            $item['live'] = 'feed-' . $feed['id'];
            foreach ($news->getLatest($feed['category']) as $article) {
                $item['children'][] = ['label' => $article['title'], 'link' => NewsFeedModel::articlePath($article), 'icon' => '📰'];
            }
            $item['children'][] = ['label' => 'All ' . $feed['category'] . ' news', 'link' => FeedSourceModel::categoryUrl($feed), 'icon' => '→'];
        }
        unset($item);

        $extra = [];
        foreach ($feeds as $feed) {
            if ($feed['is_active'] && !in_array($feed['id'], $linkedIds)) {
                // keyed by URL: two feeds of the same category share one entry
                $url = FeedSourceModel::categoryUrl($feed);
                $extra[$url] = ['label' => $feed['category'], 'link' => $url, 'icon' => '📰'];
            }
        }
        // The automatic News menu can be switched off in Admin > Nav Menu
        if ($extra === [] || !\App\Libraries\SiteInfo::get('show_news_menu')) {
            return $tree;
        }

        $extra = array_values($extra);
        foreach ($news->orderBy('pub_date', 'DESC')->orderBy('id', 'DESC')->findAll(5) as $article) {
            $extra[] = ['label' => $article['title'], 'link' => NewsFeedModel::articlePath($article), 'icon' => '🆕'];
        }

        foreach ($tree as &$item) {
            if (strcasecmp(trim((string) $item['label']), 'News') === 0) {
                $item['children'] = array_merge($item['children'], $extra);
                $item['live'] = 'news';
                return $tree;
            }
        }
        unset($item);

        $tree[] = ['label' => 'News', 'link' => '/news', 'live' => 'news', 'children' => $extra];
        return $tree;
    }

    /** A link typed by the admin wins; an empty one or "#" becomes the feed's page */
    private function linkToFeed(array $item, array $feeds): array
    {
        $feed = $feeds[$item['feed_source_id'] ?? 0] ?? null;
        if ($feed && $feed['is_active'] && in_array($item['link'] ?? '', ['', '#'], true)) {
            $item['link'] = FeedSourceModel::categoryUrl($feed);
        }
        return $item;
    }

    /** Top-level items only, for populating the "Parent" dropdown in the admin form */
    public function getTopLevelOptions(): array
    {
        return $this->where('parent_id', null)->orderBy('sort_order', 'ASC')->findAll();
    }
}
