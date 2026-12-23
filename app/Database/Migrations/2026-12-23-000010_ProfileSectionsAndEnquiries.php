<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

/**
 * Business profiles: date of birth, personal website, social pages, signature photo,
 * "Great Signature for the World", message, family photo shape and write-up, and a
 * visible/hidden switch per section. Enquiry and "Suggest a Profile" messages.
 * Mahatma Gandhi's profile replaces the Sunny Roy sample (which is hidden, not deleted).
 */
class ProfileSectionsAndEnquiries extends Migration
{
    private const COLUMNS = [
        'dob'              => 'date NULL',
        'personal_website' => "varchar(255) NOT NULL DEFAULT ''",
        'facebook'         => "varchar(255) NOT NULL DEFAULT ''",
        'instagram'        => "varchar(255) NOT NULL DEFAULT ''",
        'threads'          => "varchar(255) NOT NULL DEFAULT ''",
        'x_url'            => "varchar(255) NOT NULL DEFAULT ''",
        'youtube'          => "varchar(255) NOT NULL DEFAULT ''",
        'signature_image'  => 'varchar(255) NULL',
        'great_signature'  => 'text NULL',
        'message'          => 'text NULL',
        'family_shape'     => "varchar(10) NOT NULL DEFAULT 'round'",
        'family_note'      => 'text NULL',
        'hidden_sections'  => "varchar(255) NOT NULL DEFAULT ''",
    ];

    public function up()
    {
        $this->db->resetDataCache();
        foreach (self::COLUMNS as $name => $type) {
            if (!$this->db->fieldExists($name, 'entrepreneurs')) {
                $this->db->query("ALTER TABLE `entrepreneurs` ADD `{$name}` {$type}");
            }
        }
        $this->db->resetDataCache();

        $this->db->query("CREATE TABLE IF NOT EXISTS `enquiries` (
  `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
  `entrepreneur_id` int(10) UNSIGNED NULL,
  `kind` varchar(20) NOT NULL,
  `name` varchar(120) NOT NULL,
  `mobile` varchar(30) NOT NULL,
  `email` varchar(191) NOT NULL DEFAULT '',
  `suggest_name` varchar(120) NOT NULL DEFAULT '',
  `suggest_mobile` varchar(30) NOT NULL DEFAULT '',
  `suggest_email` varchar(191) NOT NULL DEFAULT '',
  `company` varchar(191) NOT NULL DEFAULT '',
  `message` text NULL,
  `ip` varchar(45) NOT NULL DEFAULT '',
  `is_read` tinyint(1) NOT NULL DEFAULT 0,
  `created_at` datetime NULL,
  KEY `kind_read` (`kind`, `is_read`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");

        // On a new, empty database the seeder adds the profile instead
        $profiles = $this->db->table('entrepreneurs');
        if ($profiles->countAllResults() > 0 && $this->db->table('entrepreneurs')->where('slug', 'mahatma-gandhi')->countAllResults() === 0) {
            $data = require APPPATH . 'Database/gandhi_profile.php';
            $now  = date('Y-m-d H:i:s');
            $this->db->table('entrepreneurs')->where('slug', 'sunny-roy')->update(['is_active' => 0]);
            $this->db->table('entrepreneurs')->insert($data['profile'] + ['created_at' => $now, 'updated_at' => $now]);
            $id = $this->db->insertID();
            foreach (['achievements' => 'entrepreneur_achievements', 'awards' => 'entrepreneur_awards'] as $part => $table) {
                foreach ($data[$part] as $i => $row) {
                    $this->db->table($table)->insert($row + ['entrepreneur_id' => $id, 'sort_order' => $i]);
                }
            }
        }
    }

    public function down()
    {
        $this->forge->dropTable('enquiries', true);
    }
}
