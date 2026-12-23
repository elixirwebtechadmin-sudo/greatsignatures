<?php

namespace App\Libraries;

/**
 * Site-wide settings edited in Admin > Site Settings and Admin > Country Tabs.
 * Read once per page. Until the database update has been run, the starting
 * values below are used, so the site keeps working.
 */
class SiteInfo
{
    public const DEFAULTS = [
        'site_name'          => 'World News TV',
        'logo'               => 'assets/home/logo-world-news-tv.png',
        'top_email'          => 'info@greatsignatures.com',
        'top_phone'          => '',
        'sig_banner_text'    => 'People who made GREAT SIGNATURES in the world',
        'sig_banner_image'   => 'assets/home/hero-flags.jpg',
        'sig_banner_opacity' => 25,
        'sig_banner_active'  => 1,
        'show_news_menu'     => 1,
        'row1_source'        => '',
        'row2_source'        => '',
    ];

    public const DEFAULT_REGIONS = [
        ['name' => 'Africa',        'color' => '#7f00ff', 'thumb' => 'assets/home/region-thumb-africa.jpg'],
        ['name' => 'Antarctica',    'color' => '#4a0081', 'thumb' => 'assets/home/region-thumb-antarctica.jpg'],
        ['name' => 'Asia',          'color' => '#0000ff', 'thumb' => 'assets/home/region-thumb-asia.jpg'],
        ['name' => 'Australia',     'color' => '#028001', 'thumb' => 'assets/home/region-thumb-australia.jpg'],
        ['name' => 'Europe',        'color' => '#ffff01', 'thumb' => 'assets/home/region-thumb-europe.jpg'],
        ['name' => 'North America', 'color' => '#ffa502', 'thumb' => 'assets/home/region-thumb-north-america.jpg'],
        ['name' => 'South America', 'color' => '#ff0000', 'thumb' => 'assets/home/region-thumb-south-america.jpg'],
    ];

    private static ?array $settings = null;
    private static ?array $regions  = null;

    public static function get(?string $key = null)
    {
        if (self::$settings === null) {
            self::$settings = self::DEFAULTS;
            if (self::tableReady('site_settings')) {
                $row = db_connect()->table('site_settings')->where('id', 1)->get()->getRowArray();
                if ($row) {
                    self::$settings = array_merge(self::DEFAULTS, array_intersect_key($row, self::DEFAULTS));
                }
            }
        }
        return $key === null ? self::$settings : (self::$settings[$key] ?? null);
    }

    public static function regions(): array
    {
        if (self::$regions === null) {
            self::$regions = self::tableReady('regions')
                ? db_connect()->table('regions')->where('is_active', 1)->orderBy('sort_order', 'ASC')->orderBy('id', 'ASC')->get()->getResultArray()
                : array_map(static fn ($r) => $r + ['link' => ''], self::DEFAULT_REGIONS);
        }
        return self::$regions;
    }

    /** Dark text on light colours such as yellow, white text on the rest */
    public static function textColor(string $hex): string
    {
        [$r, $g, $b] = sscanf(ltrim($hex, '#') . '000000', '%2x%2x%2x');
        return (0.299 * $r + 0.587 * $g + 0.114 * $b) > 170 ? '#6b6363' : '#ffffff';
    }

    public static function forget(): void
    {
        self::$settings = self::$regions = null;
    }

    private static function tableReady(string $table): bool
    {
        try {
            return db_connect()->tableExists($table);
        } catch (\Throwable $e) {
            return false;
        }
    }
}
