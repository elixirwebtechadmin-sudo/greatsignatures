<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

/** Boxes under the World Days strip on the homepage: Events by Country and Trade Shows */
class EventBoxes extends Migration
{
    public function up()
    {
        $this->db->query("CREATE TABLE IF NOT EXISTS `event_boxes` (
  `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
  `title` varchar(120) NOT NULL,
  `text` varchar(500) NOT NULL DEFAULT '',
  `button_text` varchar(60) NOT NULL DEFAULT '',
  `link` varchar(500) NOT NULL DEFAULT '',
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `sort_order` int(11) NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");

        if ($this->db->table('event_boxes')->countAllResults() === 0) {
            $this->db->table('event_boxes')->insertBatch(self::defaults());
        }
    }

    public static function defaults(): array
    {
        return [
            ['title' => 'Events by Country', 'text' => 'Business events, conferences and expos around the world, country by country.', 'button_text' => 'See events by country', 'link' => 'https://10times.com/events/by-country', 'is_active' => 1, 'sort_order' => 1],
            ['title' => 'Trade Shows', 'text' => 'Upcoming trade shows and exhibitions for every industry.', 'button_text' => 'See trade shows', 'link' => 'https://10times.com/tradeshows', 'is_active' => 1, 'sort_order' => 2],
        ];
    }

    public function down()
    {
        $this->forge->dropTable('event_boxes', true);
    }
}
