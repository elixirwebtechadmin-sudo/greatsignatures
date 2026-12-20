<?php

namespace App\Models;

use CodeIgniter\Model;

class EntrepreneurMomentModel extends Model
{
    protected $table         = 'entrepreneur_moments';
    protected $primaryKey    = 'id';
    protected $allowedFields = ['entrepreneur_id', 'image', 'caption', 'sort_order'];
}
