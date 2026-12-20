<?php

namespace App\Models;

class HeroBannerModel extends SiteSettingModel
{
    protected $table         = 'hero_banner';
    protected $primaryKey    = 'id';
    protected $allowedFields = [
        'tag', 'headline', 'stat1', 'stat2', 'cta_text', 'cta_link',
        'hashtag', 'footnote', 'image', 'badge_eyebrow', 'badge_name', 'badge_name2',
        'is_active', 'updated_at',
    ];
}
