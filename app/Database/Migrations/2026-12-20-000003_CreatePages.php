<?php

namespace App\Database\Migrations;

use App\Models\PageModel;
use CodeIgniter\Database\Migration;

/** Pages such as the privacy policy, edited in Admin > Pages */
class CreatePages extends Migration
{
    public function up()
    {
        $this->db->query(PageModel::CREATE_SQL);
        (new PageModel())->addDefaults();
    }

    public function down()
    {
        $this->forge->dropTable('pages', true);
    }
}
