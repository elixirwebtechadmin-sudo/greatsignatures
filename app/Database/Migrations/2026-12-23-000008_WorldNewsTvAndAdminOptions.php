<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

/**
 * - Site name becomes World News TV (only where the old name is still set)
 * - Switch for the automatic News menu; News menu and Business Profiles menu item off
 * - Floating "Call now" box off
 * - Privacy policy mentions the Google language menu
 */
class WorldNewsTvAndAdminOptions extends Migration
{
    private const PRIVACY_OLD = 'Our public pages do not set cookies, and we do not use advertising or analytics trackers. Our staff login area uses cookies that are needed to keep the login secure.';
    private const PRIVACY_NEW = 'We do not use advertising or analytics trackers. The language menu at the top of each page is provided by Google Translate: it loads from Google, which receives technical information such as your IP address and may set cookies, especially when you choose a language. Our staff login area uses cookies that are needed to keep the login secure.';

    public function up()
    {
        if (!$this->db->fieldExists('show_news_menu', 'site_settings')) {
            $this->db->query('ALTER TABLE `site_settings` ADD `show_news_menu` tinyint(1) NOT NULL DEFAULT 1');
        }
        $this->db->table('site_settings')->where('id', 1)->update(['show_news_menu' => 0]);
        $this->db->table('site_settings')->where('site_name', 'Great Signatures')->update(['site_name' => 'World News TV']);

        $this->db->table('footer_brand')->where('name', 'Great')->where('highlight', 'Signatures')->update(['name' => 'World News', 'highlight' => 'TV']);
        $this->db->table('call_widget')->update(['is_active' => 0]);
        $this->db->table('nav_menu')->where('label', 'Business Profiles')->where('parent_id', null)->update(['is_active' => 0]);

        if ($this->db->tableExists('pages')) {
            $this->db->query('UPDATE `pages` SET `content` = REPLACE(`content`, ?, ?)', [self::PRIVACY_OLD, self::PRIVACY_NEW]);
            $this->db->query("UPDATE `pages` SET `content` = REPLACE(`content`, 'Great Signatures', 'World News TV')");
        }
    }

    public function down()
    {
    }
}
