<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

/** Layout Row 1 and 2 show the latest RSS news by themselves */
class LayoutRowsLatestNews extends Migration
{
    public function up()
    {
        $this->db->resetDataCache();
        if ($this->db->tableExists('site_settings') && $this->db->fieldExists('row1_source', 'site_settings')) {
            $this->db->table('site_settings')->where('id', 1)->update(['row1_source' => '*', 'row2_source' => '*']);
        }
    }

    public function down()
    {
    }
}
