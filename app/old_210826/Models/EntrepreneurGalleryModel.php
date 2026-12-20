<?php

namespace App\Models;

use CodeIgniter\Model;

class EntrepreneurGalleryModel extends Model
{
    protected $table         = 'entrepreneur_gallery';
    protected $primaryKey    = 'id';
    protected $allowedFields = ['entrepreneur_id', 'image', 'sort_order'];
}
