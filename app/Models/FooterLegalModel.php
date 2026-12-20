<?php

namespace App\Models;

use CodeIgniter\Model;

class FooterLegalModel extends Model
{
    protected $table         = 'footer_legal';
    protected $primaryKey    = 'id';
    protected $useTimestamps = true;
    protected $allowedFields = ['label', 'link', 'sort_order', 'is_active'];

    public function getActive(): array
    {
        return $this->where('is_active', 1)->orderBy('sort_order', 'ASC')->findAll();
    }
}
