<?php

namespace App\Libraries;

use App\Models\NewsFeedModel;

/**
 * The "Special reports" box on the homepage. Either typed in the admin panel,
 * or filled by itself from the RSS news: the newest article with a photo is
 * the main story and the next 4 headlines are the points.
 */
class SpecialReport
{
    /** @return array{label:string,title:string,link:string,image:?string,points:array<int,array{text:string,link:?string}>}|null */
    public static function get(): ?array
    {
        $db = db_connect();
        if (!$db->tableExists('special_report')) {
            return self::typed(self::starting());
        }
        $row = $db->table('special_report')->where('id', 1)->get()->getRowArray();
        if (!$row || !$row['is_active']) {
            return null;
        }
        if ($row['source'] !== '' && ($auto = self::fromNews($row))) {
            return $auto;
        }
        return self::typed($row);
    }

    private static function typed(array $row): array
    {
        $points = array_values(array_filter(array_map('trim', preg_split('/\R/', (string) $row['points']))));
        return [
            'label'  => (string) $row['label'],
            'title'  => (string) $row['title'],
            'link'   => (string) $row['link'],
            'image'  => $row['image'] ?: null,
            'points' => array_map(static fn ($p) => ['text' => $p, 'link' => null], $points),
        ];
    }

    private static function fromNews(array $row): ?array
    {
        $q = (new NewsFeedModel())->orderBy('pub_date', 'DESC')->orderBy('id', 'DESC');
        if ($row['source'] !== '*') {
            $q->where('category', $row['source']);
        }
        $news = $q->findAll(20);
        $main = null;
        foreach ($news as $a) {
            if (trim((string) $a['image_url']) !== '') {
                $main = $a;
                break;
            }
        }
        if (!$main) {
            return null;
        }
        $points = [];
        foreach ($news as $a) {
            if ($a['id'] !== $main['id'] && count($points) < 4) {
                $points[] = ['text' => $a['title'], 'link' => NewsFeedModel::articlePath($a)];
            }
        }
        $date = $main['pub_date'] ? date('j F Y', strtotime($main['pub_date'])) : '';
        return [
            'label'  => trim(($row['label'] !== '' ? preg_replace('/:.*$/', '', $row['label']) : 'Special reports') . ($date ? ': ' . $date : '')),
            'title'  => $main['title'],
            'link'   => NewsFeedModel::articlePath($main),
            'image'  => $main['image_url'],
            'points' => $points,
        ];
    }

    /** Shown until "Update database" has been run */
    private static function starting(): array
    {
        return [
            'label' => 'Special reports: October 7th 2023',
            'title' => 'GBP exchange rates climb despite warnings regarding the UK economy',
            'link'  => '/news/business',
            'image' => 'assets/home/special-report-coins.jpg',
            'points' => "The Pound began the week in a volatile fashion, trading in over a 1-cent range against the Euro after testing the 1.1650 handle once again.\nSterling has also climbed recently against the US Dollar, driven by a combination of Sterling strength and US Dollar weakness.\nMarkets remain cautious as analysts flag broader risks to the UK economic outlook heading into Q4.\nTraders are watching central bank commentary closely for signals on the next rate decision.",
        ];
    }
}
