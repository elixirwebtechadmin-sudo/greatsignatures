<?php

namespace App\Models;

use CodeIgniter\Model;

class HeroBannerModel extends Model
{
    protected $table         = 'hero_banner';
    protected $primaryKey    = 'id';
    protected $useTimestamps = true;
    protected $allowedFields = [
        'tag', 'headline', 'stat1', 'stat2', 'cta_text', 'cta_link',
        'hashtag', 'footnote', 'image', 'background_image',
        'badge_eyebrow', 'badge_name', 'badge_name2',
        'is_active', 'sort_order',
    ];

    /** All active hero slides for the homepage carousel, in display order */
    public function getActive(): array
    {
        return $this->where('is_active', 1)->orderBy('sort_order', 'ASC')->findAll();
    }
}
