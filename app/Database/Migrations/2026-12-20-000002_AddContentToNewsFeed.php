<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

/** Full text of articles written in the admin panel. It stays NULL for RSS items. */
class AddContentToNewsFeed extends Migration
{
    public function up()
    {
        if (! $this->db->fieldExists('content', 'news_feed')) {
            $this->db->query('ALTER TABLE `news_feed` ADD `content` MEDIUMTEXT CHARACTER SET utf8mb4 NULL');
        }
    }

    public function down()
    {
        $this->forge->dropColumn('news_feed', 'content');
    }
}
