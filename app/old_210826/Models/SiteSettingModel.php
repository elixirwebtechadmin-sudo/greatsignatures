<?php

namespace App\Models;

use CodeIgniter\Model;

/**
 * Base helper for the three singleton settings tables (hero_banner, promo_strip, call_widget).
 * Each of these tables should only ever contain a single row (id = 1).
 */
class SiteSettingModel extends Model
{
    /** Fetches row #1, or an empty defaults array if none exists yet */
    public function getSingleton(): array
    {
        $row = $this->find(1);
        return $row ?? [];
    }

    /** Creates or updates row #1 */
    public function saveSingleton(array $data): bool
    {
        $data['updated_at'] = date('Y-m-d H:i:s');
        if ($this->find(1)) {
            return $this->update(1, $data);
        }
        $data['id'] = 1;
        return (bool) $this->insert($data);
    }
}
