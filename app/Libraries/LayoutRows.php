<?php

namespace App\Libraries;

use App\Models\HomeArticleModel;
use App\Models\NewsFeedModel;

/**
 * What Layout Row 1 and 2 on the homepage show. Each row can show:
 *  - '*'       the 3 latest articles from all RSS feeds (row 2 shows the next 3)
 *  - a category the 3 latest articles of that news category
 *  - ''        the articles typed in Admin > Layout Rows
 */
class LayoutRows
{
    public const LATEST = '*';

    /** @return array{1: array, 2: array} cards for both rows */
    public static function all(): array
    {
        $used = [];
        $rows = [];
        foreach ([1 => 'grid1', 2 => 'grid2'] as $n => $section) {
            $news = self::news((string) SiteInfo::get('row' . $n . '_source'), $used);
            if (count($news) >= 3) {
                $used = array_merge($used, array_column($news, 'id'));
                $rows[$n] = array_map(static fn ($a) => [
                    'title'       => $a['title'],
                    'image'       => $a['image_url'],
                    'description' => mb_strimwidth(trim(strip_tags((string) $a['description'])), 0, 260, '…'),
                    'link_url'    => NewsFeedModel::articlePath($a),
                    'link_text'   => 'Read more',
                    'source'      => trim(($a['source'] ?? '') . ' · ' . ($a['category'] ?? ''), ' ·'),
                ], $news);
            } else {
                $rows[$n] = (new HomeArticleModel())->getSection($section);
            }
        }
        return $rows;
    }

    /** 3 newest articles, photos first, never one already used by the row above */
    private static function news(string $source, array $skip): array
    {
        if ($source === '') {
            return [];
        }
        $q = (new NewsFeedModel())->orderBy('pub_date', 'DESC')->orderBy('id', 'DESC');
        if ($source !== self::LATEST) {
            $q->where('category', $source);
        }
        if ($skip) {
            $q->whereNotIn('id', $skip);
        }
        $recent = $q->findAll(30);

        // Prefer articles that have a photo, newest first
        $withPhoto = array_values(array_filter($recent, static fn ($a) => trim((string) $a['image_url']) !== ''));
        $picked    = array_slice($withPhoto, 0, 3);
        foreach ($recent as $a) {
            if (count($picked) >= 3) {
                break;
            }
            if (!in_array($a, $picked, true)) {
                $picked[] = $a;
            }
        }
        return $picked;
    }
}
