<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

/** Menu, footer, links and page text: "Entrepreneurs" becomes "Business Profiles" */
class RenameEntrepreneursToBusinessProfiles extends Migration
{
    private const PAGE_TEXT = [
        '- Profile information: we publish profiles of entrepreneurs.'
            => '- Profile information: we publish business profiles.',
        '## Entrepreneur profiles'
            => '## Business profiles',
        '## Contacting a featured entrepreneur'
            => '## Contacting someone we have featured',
        '- Entrepreneur profiles: the story'
            => '- Business profiles: the story',
        'To suggest an entrepreneur, ask'
            => 'To suggest someone for a business profile, ask',
        '- "Profile": suggest an entrepreneur,'
            => '- "Profile": suggest someone for a business profile,',
    ];

    public function up()
    {
        foreach (['nav_menu', 'footer_menu'] as $table) {
            $this->db->table($table)->where('label', 'Entrepreneurs')->update(['label' => 'Business Profiles']);
        }
        foreach (['nav_menu' => 'link', 'footer_menu' => 'link', 'home_articles' => 'link_url', 'banners' => 'link_url'] as $table => $column) {
            $this->db->table($table)->where($column, '/entrepreneurs')->update([$column => '/business-profiles']);
        }
        foreach (self::PAGE_TEXT as $old => $new) {
            $this->db->query('UPDATE `pages` SET `content` = REPLACE(`content`, ?, ?) WHERE INSTR(`content`, ?) > 0', [$old, $new, $old]);
        }
    }

    public function down()
    {
        // The old address still works, so nothing needs to be undone
    }
}
