<?php

namespace App\Models;

use CodeIgniter\Model;

class EntrepreneurAwardModel extends Model
{
    protected $table         = 'entrepreneur_awards';
    protected $primaryKey    = 'id';
    protected $allowedFields = ['entrepreneur_id', 'icon', 'name', 'organization', 'sort_order'];
}
