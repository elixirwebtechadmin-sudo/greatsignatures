<?php

namespace App\Models;

use CodeIgniter\Model;

/** Simple text pages (privacy policy, about us...) that open at /{slug} */
class PageModel extends Model
{
    protected $table         = 'pages';
    protected $primaryKey    = 'id';
    protected $useTimestamps = true;
    protected $allowedFields = ['slug', 'title', 'content', 'is_active', 'layout'];

    /** Also shown in the admin panel, for sites where the migration cannot be run */
    public const CREATE_SQL = 'CREATE TABLE IF NOT EXISTS `pages` (
  `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
  `slug` varchar(191) NOT NULL UNIQUE,
  `title` varchar(191) NOT NULL,
  `content` mediumtext NOT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4';

    public static function defaults(): array
    {
        return require APPPATH . 'Database/default_pages.php';
    }

    /** False until the pages table has been created */
    public function ready(): bool
    {
        return $this->db->tableExists($this->table);
    }

    /** Fills an empty table with the starting pages */
    public function addDefaults(): void
    {
        if ($this->countAllResults() === 0) {
            foreach (self::defaults() as $page) {
                $this->insert($this->fit($page) + ['is_active' => 1]);
            }
        }
    }

    /** Adds any starting page that is missing and links them in the footer. Existing pages are not changed. */
    public function installDefaults(): int
    {
        $added = 0;
        foreach (self::defaults() as $page) {
            if (! $this->slugTaken($page['slug'])) {
                $this->insert($this->fit($page) + ['is_active' => 1]);
                $added++;
            }
        }

        // Only links that were never set
        foreach (['About Us' => '/about-us', 'Contact Us' => '/contact-us'] as $label => $link) {
            (new FooterMenuModel())->where('label', $label)->whereIn('link', ['', '#'])->set(['link' => $link])->update();
        }
        return $added;
    }

    /** Leaves out the layout until the database has that column */
    private function fit(array $page): array
    {
        if (!$this->db->fieldExists('layout', $this->table)) {
            unset($page['layout']);
        }
        return $page;
    }

    /** The page to show to visitors, or null. Before the table exists, the starting text is used. */
    public function findPublic(string $slug): ?array
    {
        if ($this->ready()) {
            return $this->where('slug', $slug)->where('is_active', 1)->first();
        }
        foreach (self::defaults() as $page) {
            if ($page['slug'] === strtolower($slug)) {
                return $page;
            }
        }
        return null;
    }

    /** Is this address used by any page, including hidden ones? */
    public function slugTaken(string $slug, ?int $ignoreId = null): bool
    {
        if (! $this->ready()) {
            return in_array($slug, array_column(self::defaults(), 'slug'), true);
        }
        $query = $this->where('slug', $slug);
        if ($ignoreId) {
            $query->where('id !=', $ignoreId);
        }
        return $query->countAllResults() > 0;
    }
}
