<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

/** "Business Profiles" is now called "Unique Profiles", at /unique-profiles (the old address forwards) */
class UniqueProfiles extends Migration
{
    public function up()
    {
        foreach (['footer_menu', 'nav_menu'] as $table) {
            if (!$this->db->tableExists($table)) {
                continue;
            }
            $this->db->table($table)->where('label', 'Business Profiles')->update(['label' => 'Unique Profiles']);
            $this->db->table($table)->where('link', '/business-profiles')->update(['link' => '/unique-profiles']);
        }
        if ($this->db->tableExists('pages')) {
            foreach (['Business Profiles' => 'Unique Profiles', 'Business profiles' => 'Unique profiles', 'business profiles' => 'unique profiles', 'business profile' => 'unique profile'] as $from => $to) {
                $this->db->query('UPDATE `pages` SET `content` = REPLACE(`content`, ?, ?)', [$from, $to]);
            }
        }
    }

    public function down()
    {
    }
}
