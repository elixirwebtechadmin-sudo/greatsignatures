<?php

namespace App\Models;

use CodeIgniter\Model;

class EntrepreneurFamilyModel extends Model
{
    protected $table         = 'entrepreneur_family';
    protected $primaryKey    = 'id';
    protected $allowedFields = ['entrepreneur_id', 'photo', 'name', 'relation', 'sort_order'];
}
