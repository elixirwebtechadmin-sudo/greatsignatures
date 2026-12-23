<?php

namespace App\Database\Migrations;

use App\Libraries\SiteInfo;
use CodeIgniter\Database\Migration;

/** Admin > Site Settings (logo, top bar, profile banner) and Admin > Country Tabs */
class AddSiteSettingsAndRegions extends Migration
{
    public function up()
    {
        $this->db->query("CREATE TABLE IF NOT EXISTS `site_settings` (
  `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
  `site_name` varchar(100) NOT NULL DEFAULT '',
  `logo` varchar(500) NULL,
  `top_email` varchar(191) NULL,
  `top_phone` varchar(50) NULL,
  `sig_banner_text` varchar(255) NULL,
  `sig_banner_image` varchar(500) NULL,
  `sig_banner_opacity` tinyint(3) UNSIGNED NOT NULL DEFAULT 25,
  `sig_banner_active` tinyint(1) NOT NULL DEFAULT 1,
  `updated_at` datetime NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");

        $this->db->query("CREATE TABLE IF NOT EXISTS `regions` (
  `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
  `name` varchar(60) NOT NULL,
  `link` varchar(500) NULL,
  `color` varchar(7) NOT NULL DEFAULT '#0b1440',
  `thumb` varchar(500) NULL,
  `sort_order` int(11) NOT NULL DEFAULT 0,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` datetime NULL,
  `updated_at` datetime NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");

        $now = date('Y-m-d H:i:s');
        if ($this->db->table('site_settings')->countAllResults() === 0) {
            $email = $this->db->tableExists('footer_brand') ? $this->db->table('footer_brand')->select('email')->get()->getRow('email') : null;
            $this->db->table('site_settings')->insert(['id' => 1, 'top_email' => $email ?: SiteInfo::DEFAULTS['top_email'], 'updated_at' => $now] + array_intersect_key(SiteInfo::DEFAULTS, array_flip(['site_name', 'logo', 'top_email', 'top_phone', 'sig_banner_text', 'sig_banner_image', 'sig_banner_opacity', 'sig_banner_active'])));
        }
        if ($this->db->table('regions')->countAllResults() === 0) {
            foreach (SiteInfo::DEFAULT_REGIONS as $i => $region) {
                $this->db->table('regions')->insert($region + ['link' => '', 'sort_order' => $i + 1, 'is_active' => 1, 'created_at' => $now, 'updated_at' => $now]);
            }
        }
    }

    public function down()
    {
        $this->forge->dropTable('regions', true);
        $this->forge->dropTable('site_settings', true);
    }
}
