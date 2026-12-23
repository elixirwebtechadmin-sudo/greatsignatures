<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

/** Remembers why a feed could not be read, shown in Admin > RSS Feeds */
class FeedLastError extends Migration
{
    public function up()
    {
        $this->db->resetDataCache();
        if (!$this->db->fieldExists('last_fetched_at', 'feed_sources')) {
            $this->db->query('ALTER TABLE `feed_sources` ADD `last_fetched_at` datetime NULL');
        }
        if (!$this->db->fieldExists('last_error', 'feed_sources')) {
            $this->db->query("ALTER TABLE `feed_sources` ADD `last_error` varchar(255) NOT NULL DEFAULT ''");
        }
    }

    public function down()
    {
    }
}
