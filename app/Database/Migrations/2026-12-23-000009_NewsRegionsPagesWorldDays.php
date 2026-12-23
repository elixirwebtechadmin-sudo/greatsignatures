<?php

namespace App\Database\Migrations;

use App\Models\PageModel;
use CodeIgniter\Database\Migration;

/**
 * - Guardian feeds for regions and sections (only those not added already)
 * - Country tabs and footer links point at their news pages or pages
 * - List layouts for pages, and the new footer pages
 * - Layout Row 1 and 2 show World and Business news
 * - World Days calendar
 */
class NewsRegionsPagesWorldDays extends Migration
{
    private const G = 'https://www.theguardian.com/';

    /** category => Guardian feed path */
    private const FEEDS = [
        'World'           => 'world/rss',
        'Africa'          => 'world/africa/rss',
        'Antarctica'      => 'world/antarctica/rss',
        'Asia'            => 'world/asia/rss',
        'Australia'       => 'australia-news/rss',
        'Europe'          => 'world/europe-news/rss',
        'North America'   => 'us-news/rss',
        'South America'   => 'world/americas/rss',
        'India'           => 'world/india/rss',
        'United Kingdom'  => 'uk-news/rss',
        'Gulf'            => 'world/middleeast/rss',
        'Business'        => 'uk/business/rss',
        'Technology'      => 'uk/technology/rss',
        'Health'          => 'society/health/rss',
        'Lifestyle'       => 'uk/lifeandstyle/rss',
        'Pharmaceuticals' => 'business/pharmaceuticals-industry/rss',
        'Real Estate'     => 'money/property/rss',
        'Travel'          => 'uk/travel/rss',
        'Fashion'         => 'fashion/rss',
        'Must Reads'      => 'news/series/the-long-read/rss',
    ];

    /** footer label => link, only set where the link is still empty */
    private const FOOTER = [
        'Africa' => '/news/africa', 'Antarctica' => '/news/antarctica', 'Asia' => '/news/asia',
        'Australia' => '/news/australia', 'Europe' => '/news/europe', 'North America' => '/news/north-america',
        'South America' => '/news/south-america', 'India' => '/news/india', 'United Kingdom' => '/news/united-kingdom',
        'Gulf' => '/news/gulf', 'Health' => '/news/health', 'Logistics' => '/news/business', 'Lifestyle' => '/news/lifestyle',
        'Pharmaceuticals' => '/news/pharmaceuticals', 'Real Estate' => '/news/real-estate', 'Textiles' => '/news/fashion',
        'Travel' => '/news/travel', 'Technology' => '/news/technology', 'Articles' => '/news', 'Must Reads' => '/news/must-reads',
        'Books' => '/books', 'Copyright' => '/copyright', 'Global Editions' => '/global-editions', 'Guidelines' => '/guidelines',
        'Advertise with Us' => '/advertise-with-us', 'Career' => '/career', 'CSR' => '/csr',
        '100 Best Companies' => '/100-best-companies', 'Women Entrepreneurs' => '/women-entrepreneurs',
        'Most Admired' => '/most-admired', 'Worlds Most Admired Companies' => '/most-admired',
        'Entrepreneurs' => '/business-profiles', 'Small Success Stories' => '/business-profiles', 'World Days' => '/world-days',
    ];

    public function up()
    {
        $now = date('Y-m-d H:i:s');
        $this->db->resetDataCache(); // tables made by earlier updates in this same run

        // Feeds
        if (!$this->db->fieldExists('last_fetched_at', 'feed_sources')) {
            $this->db->query('ALTER TABLE `feed_sources` ADD `last_fetched_at` datetime NULL');
        }
        $sort = (int) $this->db->table('feed_sources')->selectMax('sort_order')->get()->getRow('sort_order');
        foreach (self::FEEDS as $category => $path) {
            $url = self::G . $path;
            if ($this->db->table('feed_sources')->where('rss_url', $url)->countAllResults() === 0) {
                $this->db->table('feed_sources')->insert([
                    'category' => $category, 'rss_url' => $url, 'source_name' => 'The Guardian',
                    'is_active' => 1, 'sort_order' => ++$sort, 'created_at' => $now, 'updated_at' => $now,
                ]);
            }
        }

        // Country tabs and footer links
        if ($this->db->tableExists('regions')) {
            foreach (self::FOOTER as $label => $link) {
                $this->db->table('regions')->where('name', $label)->groupStart()->where('link', '')->orWhere('link', null)->orWhere('link', '#')->groupEnd()->update(['link' => $link]);
            }
        }
        foreach (self::FOOTER as $label => $link) {
            $this->db->table('footer_menu')->where('label', $label)->groupStart()->where('link', '')->orWhere('link', '#')->groupEnd()->update(['link' => $link]);
        }

        // Pages: list layouts and the new pages
        if ($this->db->tableExists('pages')) {
            if (!$this->db->fieldExists('layout', 'pages')) {
                $this->db->query("ALTER TABLE `pages` ADD `layout` varchar(20) NOT NULL DEFAULT 'text'");
                $this->db->resetDataCache(); // so the new column is seen straight away
            }
            (new PageModel())->installDefaults();
            // Pages added by an earlier update in this run had no layout column yet
            foreach (PageModel::defaults() as $page) {
                if (($page['layout'] ?? 'text') !== 'text') {
                    $this->db->table('pages')->where('slug', $page['slug'])->where('layout', 'text')->update(['layout' => $page['layout']]);
                }
            }
        }

        // Layout rows
        if ($this->db->tableExists('site_settings')) {
            foreach (['row1_source' => 'World', 'row2_source' => 'Business'] as $field => $value) {
                if (!$this->db->fieldExists($field, 'site_settings')) {
                    $this->db->query("ALTER TABLE `site_settings` ADD `{$field}` varchar(100) NOT NULL DEFAULT ''");
                    $this->db->table('site_settings')->where('id', 1)->update([$field => $value]);
                }
            }
        }

        // World days
        $this->db->query("CREATE TABLE IF NOT EXISTS `world_days` (
  `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
  `month` tinyint(2) UNSIGNED NOT NULL,
  `day` tinyint(2) UNSIGNED NOT NULL,
  `name` varchar(200) NOT NULL,
  `note` varchar(255) NOT NULL DEFAULT '',
  `is_active` tinyint(1) NOT NULL DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");
        if ($this->db->table('world_days')->countAllResults() === 0) {
            foreach (require APPPATH . 'Database/world_days.php' as [$month, $day, $name, $note]) {
                $this->db->table('world_days')->insert(['month' => $month, 'day' => $day, 'name' => $name, 'note' => $note, 'is_active' => 1]);
            }
        }
    }

    public function down()
    {
        $this->forge->dropTable('world_days', true);
    }
}
