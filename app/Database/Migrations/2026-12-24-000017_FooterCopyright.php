<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

/** Copyright line at the bottom of every page, editable in Admin > Homepage Settings > Footer Brand */
class FooterCopyright extends Migration
{
    public function up()
    {
        $this->db->resetDataCache();
        if ($this->db->tableExists('footer_brand') && !$this->db->fieldExists('copyright', 'footer_brand')) {
            $this->db->query("ALTER TABLE `footer_brand` ADD `copyright` varchar(255) NOT NULL DEFAULT ''");
        }
    }

    public function down()
    {
    }
}
