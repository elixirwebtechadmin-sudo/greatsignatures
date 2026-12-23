<?php

namespace App\Models;

class FooterBrandModel extends SiteSettingModel
{
    protected $table         = 'footer_brand';
    protected $primaryKey    = 'id';
    protected $allowedFields = [
        'name', 'highlight', 'tagline', 'newsletter_text', 'email', 'copyright', 'updated_at',
    ];
}
