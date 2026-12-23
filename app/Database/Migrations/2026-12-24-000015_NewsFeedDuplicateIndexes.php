<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

/** Quick look-ups by link and headline, used to skip stories already saved */
class NewsFeedDuplicateIndexes extends Migration
{
    public function up()
    {
        $keys = array_column($this->db->query('SHOW INDEX FROM `news_feed`')->getResultArray(), 'Key_name');
        if (!in_array('news_link', $keys, true)) {
            $this->db->query('ALTER TABLE `news_feed` ADD KEY `news_link` (`link`(191))');
        }
        if (!in_array('news_title', $keys, true)) {
            $this->db->query('ALTER TABLE `news_feed` ADD KEY `news_title` (`title`(191))');
        }
    }

    public function down()
    {
    }
}
