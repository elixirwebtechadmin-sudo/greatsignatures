<?php

namespace App\Models;

use CodeIgniter\Model;

class BannerModel extends Model
{
    protected $table         = 'banners';
    protected $primaryKey    = 'id';
    protected $useTimestamps = true;
    protected $allowedFields = ['slot', 'image', 'link_url', 'alt_text', 'is_active', 'sort_order'];

    public const SLOTS = [
        'wtm_event'       => 'Full banner — after first article grid',
        'retail_expo'     => 'Full banner — after second article grid',
        'directory_left'  => 'Double banner — left tile',
        'directory_right' => 'Double banner — right tile',
        'awards_2023'     => 'Full banner — bottom of page',
    ];

    /** Returns the first active banner image for a slot (slots are meant to hold one live image at a time) */
    public function getBySlot(string $slot)
    {
        return $this->where('slot', $slot)->where('is_active', 1)->orderBy('sort_order', 'ASC')->first();
    }
}
