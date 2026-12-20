<?php

namespace App\Database\Migrations;

use App\Models\PageModel;
use CodeIgniter\Database\Migration;

/** Adds About Us and Contact Us, and links them in the footer */
class AddAboutAndContactPages extends Migration
{
    public function up()
    {
        (new PageModel())->installDefaults();
    }

    public function down()
    {
        // Nothing to undo: the pages may have been edited since
    }
}
