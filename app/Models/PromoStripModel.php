<?php

namespace App\Models;

class PromoStripModel extends SiteSettingModel
{
    protected $table         = 'promo_strip';
    protected $primaryKey    = 'id';
    protected $allowedFields = ['icon', 'text', 'button_text', 'button_link', 'is_active', 'updated_at'];
}
