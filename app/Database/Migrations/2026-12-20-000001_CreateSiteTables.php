<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

/**
 * Creates every table the site uses, matching the live database.
 * Tables that already exist are left untouched.
 */
class CreateSiteTables extends Migration
{
    private const TABLES = [
        'admin_users' => <<<'SQL'
            `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT,
            `name` varchar(100) NOT NULL,
            `email` varchar(191) NOT NULL,
            `password` varchar(255) NOT NULL,
            `created_at` datetime DEFAULT NULL,
            `updated_at` datetime DEFAULT NULL,
            PRIMARY KEY (`id`),
            UNIQUE KEY `email` (`email`)
            SQL,

        'banners' => <<<'SQL'
            `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT,
            `slot` varchar(60) NOT NULL,
            `image` varchar(255) NOT NULL,
            `link_url` varchar(255) NOT NULL DEFAULT '#',
            `alt_text` varchar(191) DEFAULT NULL,
            `is_active` tinyint(1) NOT NULL DEFAULT '1',
            `sort_order` int(11) NOT NULL DEFAULT '0',
            `created_at` datetime DEFAULT NULL,
            `updated_at` datetime DEFAULT NULL,
            PRIMARY KEY (`id`)
            SQL,

        'call_widget' => <<<'SQL'
            `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT,
            `icon` varchar(10) DEFAULT NULL,
            `title` varchar(100) DEFAULT NULL,
            `phone` varchar(60) DEFAULT NULL,
            `timing` varchar(100) DEFAULT NULL,
            `is_active` tinyint(1) NOT NULL DEFAULT '1',
            `updated_at` datetime DEFAULT NULL,
            PRIMARY KEY (`id`)
            SQL,

        'entrepreneurs' => <<<'SQL'
            `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT,
            `slug` varchar(191) NOT NULL,
            `name` varchar(191) NOT NULL,
            `designation` varchar(191) DEFAULT NULL,
            `company_name` varchar(191) DEFAULT NULL,
            `photo` varchar(255) DEFAULT NULL,
            `address` varchar(255) DEFAULT NULL,
            `phone` varchar(60) DEFAULT NULL,
            `email` varchar(191) DEFAULT NULL,
            `motto` text,
            `education` varchar(191) DEFAULT NULL,
            `description` text,
            `company_industry` varchar(191) DEFAULT NULL,
            `company_founded` varchar(20) DEFAULT NULL,
            `company_hq` varchar(191) DEFAULT NULL,
            `company_website` varchar(191) DEFAULT NULL,
            `is_active` tinyint(1) NOT NULL DEFAULT '1',
            `sort_order` int(11) NOT NULL DEFAULT '0',
            `created_at` datetime DEFAULT NULL,
            `updated_at` datetime DEFAULT NULL,
            PRIMARY KEY (`id`),
            UNIQUE KEY `slug` (`slug`)
            SQL,

        'entrepreneur_achievements' => <<<'SQL'
            `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT,
            `entrepreneur_id` int(10) UNSIGNED NOT NULL,
            `badge_label` varchar(20) DEFAULT NULL,
            `title` varchar(191) NOT NULL,
            `description` varchar(255) DEFAULT NULL,
            `sort_order` int(11) NOT NULL DEFAULT '0',
            PRIMARY KEY (`id`),
            KEY `entrepreneur_id` (`entrepreneur_id`),
            CONSTRAINT `fk_ach_entrepreneur` FOREIGN KEY (`entrepreneur_id`) REFERENCES `entrepreneurs` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
            SQL,

        'entrepreneur_awards' => <<<'SQL'
            `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT,
            `entrepreneur_id` int(10) UNSIGNED NOT NULL,
            `icon` varchar(20) DEFAULT NULL,
            `name` varchar(191) NOT NULL,
            `organization` varchar(191) DEFAULT NULL,
            `sort_order` int(11) NOT NULL DEFAULT '0',
            PRIMARY KEY (`id`),
            KEY `entrepreneur_id` (`entrepreneur_id`),
            CONSTRAINT `fk_award_entrepreneur` FOREIGN KEY (`entrepreneur_id`) REFERENCES `entrepreneurs` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
            SQL,

        'entrepreneur_family' => <<<'SQL'
            `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT,
            `entrepreneur_id` int(10) UNSIGNED NOT NULL,
            `photo` varchar(255) DEFAULT NULL,
            `name` varchar(191) NOT NULL,
            `relation` varchar(100) DEFAULT NULL,
            `sort_order` int(11) NOT NULL DEFAULT '0',
            PRIMARY KEY (`id`),
            KEY `entrepreneur_id` (`entrepreneur_id`),
            CONSTRAINT `fk_family_entrepreneur` FOREIGN KEY (`entrepreneur_id`) REFERENCES `entrepreneurs` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
            SQL,

        'entrepreneur_gallery' => <<<'SQL'
            `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT,
            `entrepreneur_id` int(10) UNSIGNED NOT NULL,
            `image` varchar(255) NOT NULL,
            `sort_order` int(11) NOT NULL DEFAULT '0',
            PRIMARY KEY (`id`),
            KEY `entrepreneur_id` (`entrepreneur_id`),
            CONSTRAINT `fk_gallery_entrepreneur` FOREIGN KEY (`entrepreneur_id`) REFERENCES `entrepreneurs` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
            SQL,

        'entrepreneur_moments' => <<<'SQL'
            `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT,
            `entrepreneur_id` int(10) UNSIGNED NOT NULL,
            `image` varchar(255) NOT NULL,
            `caption` varchar(255) DEFAULT NULL,
            `sort_order` int(11) NOT NULL DEFAULT '0',
            PRIMARY KEY (`id`),
            KEY `entrepreneur_id` (`entrepreneur_id`),
            CONSTRAINT `fk_moment_entrepreneur` FOREIGN KEY (`entrepreneur_id`) REFERENCES `entrepreneurs` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
            SQL,

        'feed_sources' => <<<'SQL'
            `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT,
            `category` varchar(100) NOT NULL,
            `rss_url` varchar(500) NOT NULL,
            `source_name` varchar(100) NOT NULL DEFAULT 'The Hindu',
            `is_active` tinyint(1) NOT NULL DEFAULT '1',
            `sort_order` int(11) NOT NULL DEFAULT '0',
            `created_at` datetime DEFAULT NULL,
            `updated_at` datetime DEFAULT NULL,
            PRIMARY KEY (`id`)
            SQL,

        'footer_brand' => <<<'SQL'
            `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT,
            `name` varchar(100) DEFAULT NULL,
            `highlight` varchar(100) DEFAULT NULL,
            `tagline` varchar(191) DEFAULT NULL,
            `newsletter_text` varchar(255) DEFAULT NULL,
            `email` varchar(191) DEFAULT NULL,
            `updated_at` datetime DEFAULT NULL,
            PRIMARY KEY (`id`)
            SQL,

        'footer_groups' => <<<'SQL'
            `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT,
            `title` varchar(100) NOT NULL,
            `sort_order` int(11) NOT NULL DEFAULT '0',
            `created_at` datetime DEFAULT NULL,
            `updated_at` datetime DEFAULT NULL,
            PRIMARY KEY (`id`)
            SQL,

        'footer_legal' => <<<'SQL'
            `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT,
            `label` varchar(100) NOT NULL,
            `link` varchar(255) NOT NULL DEFAULT '#',
            `is_active` tinyint(1) NOT NULL DEFAULT '1',
            `sort_order` int(11) NOT NULL DEFAULT '0',
            `created_at` datetime DEFAULT NULL,
            `updated_at` datetime DEFAULT NULL,
            PRIMARY KEY (`id`)
            SQL,

        'footer_menu' => <<<'SQL'
            `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT,
            `group_id` int(10) UNSIGNED NOT NULL,
            `label` varchar(150) NOT NULL,
            `link` varchar(255) NOT NULL DEFAULT '#',
            `icon` varchar(10) DEFAULT NULL,
            `is_active` tinyint(1) NOT NULL DEFAULT '1',
            `sort_order` int(11) NOT NULL DEFAULT '0',
            `created_at` datetime DEFAULT NULL,
            `updated_at` datetime DEFAULT NULL,
            PRIMARY KEY (`id`),
            KEY `group_id` (`group_id`),
            CONSTRAINT `fk_footer_menu_group` FOREIGN KEY (`group_id`) REFERENCES `footer_groups` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
            SQL,

        'footer_social' => <<<'SQL'
            `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT,
            `label` varchar(60) NOT NULL,
            `short` varchar(10) NOT NULL,
            `link` varchar(255) NOT NULL DEFAULT '#',
            `is_active` tinyint(1) NOT NULL DEFAULT '1',
            `sort_order` int(11) NOT NULL DEFAULT '0',
            `created_at` datetime DEFAULT NULL,
            `updated_at` datetime DEFAULT NULL,
            PRIMARY KEY (`id`)
            SQL,

        'hero_banner' => <<<'SQL'
            `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT,
            `tag` varchar(191) DEFAULT NULL,
            `headline` varchar(255) DEFAULT NULL,
            `stat1` varchar(100) DEFAULT NULL,
            `stat2` varchar(100) DEFAULT NULL,
            `cta_text` varchar(60) DEFAULT NULL,
            `cta_link` varchar(255) DEFAULT NULL,
            `hashtag` varchar(100) DEFAULT NULL,
            `footnote` varchar(255) DEFAULT NULL,
            `image` varchar(255) DEFAULT NULL,
            `background_image` varchar(255) DEFAULT NULL,
            `badge_eyebrow` varchar(60) DEFAULT NULL,
            `badge_name` varchar(100) DEFAULT NULL,
            `badge_name2` varchar(100) DEFAULT NULL,
            `is_active` tinyint(1) NOT NULL DEFAULT '1',
            `sort_order` int(11) NOT NULL DEFAULT '0',
            `updated_at` datetime DEFAULT NULL,
            PRIMARY KEY (`id`)
            SQL,

        'home_articles' => <<<'SQL'
            `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT,
            `section` varchar(30) NOT NULL DEFAULT 'grid1',
            `title` varchar(255) NOT NULL,
            `image` varchar(255) DEFAULT NULL,
            `description` text,
            `link_url` varchar(255) NOT NULL DEFAULT '#',
            `link_text` varchar(60) NOT NULL DEFAULT 'READ MORE',
            `is_active` tinyint(1) NOT NULL DEFAULT '1',
            `sort_order` int(11) NOT NULL DEFAULT '0',
            `created_at` datetime DEFAULT NULL,
            `updated_at` datetime DEFAULT NULL,
            PRIMARY KEY (`id`)
            SQL,

        'nav_menu' => <<<'SQL'
            `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT,
            `parent_id` int(10) UNSIGNED DEFAULT NULL,
            `feed_source_id` int(10) UNSIGNED DEFAULT NULL,
            `label` varchar(100) DEFAULT NULL,
            `link` varchar(255) NOT NULL DEFAULT '#',
            `icon` varchar(10) DEFAULT NULL,
            `badge_text` varchar(30) DEFAULT NULL,
            `is_active` tinyint(1) NOT NULL DEFAULT '1',
            `sort_order` int(11) NOT NULL DEFAULT '0',
            `created_at` datetime DEFAULT NULL,
            `updated_at` datetime DEFAULT NULL,
            PRIMARY KEY (`id`),
            KEY `parent_id` (`parent_id`),
            KEY `feed_source_id` (`feed_source_id`),
            CONSTRAINT `fk_nav_feed` FOREIGN KEY (`feed_source_id`) REFERENCES `feed_sources` (`id`) ON DELETE SET NULL ON UPDATE CASCADE
            SQL,

        'news_feed' => <<<'SQL'
            `id` int(11) NOT NULL AUTO_INCREMENT,
            `title` varchar(500) COLLATE utf8_unicode_ci NOT NULL,
            `link` varchar(500) COLLATE utf8_unicode_ci NOT NULL,
            `guid` varchar(500) COLLATE utf8_unicode_ci NOT NULL,
            `description` text COLLATE utf8_unicode_ci,
            `pub_date` datetime DEFAULT NULL,
            `category` varchar(255) COLLATE utf8_unicode_ci DEFAULT NULL,
            `source` varchar(100) COLLATE utf8_unicode_ci DEFAULT 'The Hindu',
            `image_url` varchar(500) COLLATE utf8_unicode_ci DEFAULT NULL,
            `created_at` datetime DEFAULT CURRENT_TIMESTAMP,
            PRIMARY KEY (`id`),
            UNIQUE KEY `guid` (`guid`)
            SQL,

        'promo_strip' => <<<'SQL'
            `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT,
            `icon` varchar(10) DEFAULT NULL,
            `text` varchar(255) DEFAULT NULL,
            `button_text` varchar(60) DEFAULT NULL,
            `button_link` varchar(255) DEFAULT NULL,
            `is_active` tinyint(1) NOT NULL DEFAULT '1',
            `updated_at` datetime DEFAULT NULL,
            PRIMARY KEY (`id`)
            SQL,
    ];

    public function up()
    {
        foreach (self::TABLES as $table => $definition) {
            $charset = $table === 'news_feed' ? 'utf8 COLLATE=utf8_unicode_ci' : 'utf8mb4';
            $this->db->query("CREATE TABLE IF NOT EXISTS `{$table}` (\n{$definition}\n) ENGINE=InnoDB DEFAULT CHARSET={$charset}");
        }
    }

    public function down()
    {
        // Children first, because of the foreign keys
        foreach (array_reverse(array_keys(self::TABLES)) as $table) {
            $this->forge->dropTable($table, true);
        }
    }
}
