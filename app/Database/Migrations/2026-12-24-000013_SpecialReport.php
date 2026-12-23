<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

/** The "Special reports" box on the homepage, editable in Admin > Special Report */
class SpecialReport extends Migration
{
    public function up()
    {
        $this->db->query("CREATE TABLE IF NOT EXISTS `special_report` (
  `id` int(10) UNSIGNED NOT NULL PRIMARY KEY,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `source` varchar(100) NOT NULL DEFAULT '',
  `label` varchar(150) NOT NULL DEFAULT '',
  `title` varchar(255) NOT NULL DEFAULT '',
  `link` varchar(500) NOT NULL DEFAULT '',
  `image` varchar(255) NULL,
  `points` text NULL,
  `updated_at` datetime NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");

        if ($this->db->table('special_report')->countAllResults() === 0) {
            $this->db->table('special_report')->insert([
                'id'        => 1,
                'is_active' => 1,
                'source'    => '',
                'label'     => 'Special reports: October 7th 2023',
                'title'     => 'GBP exchange rates climb despite warnings regarding the UK economy',
                'link'      => '/news/business',
                'image'     => 'assets/home/special-report-coins.jpg',
                'points'    => implode("\n", [
                    'The Pound began the week in a volatile fashion, trading in over a 1-cent range against the Euro after testing the 1.1650 handle once again.',
                    'Sterling has also climbed recently against the US Dollar, driven by a combination of Sterling strength and US Dollar weakness.',
                    'Markets remain cautious as analysts flag broader risks to the UK economic outlook heading into Q4.',
                    'Traders are watching central bank commentary closely for signals on the next rate decision.',
                ]),
            ]);
        }
    }

    public function down()
    {
        $this->forge->dropTable('special_report', true);
    }
}
