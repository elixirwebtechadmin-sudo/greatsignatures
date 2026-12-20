<?php

namespace App\Models;

use CodeIgniter\Model;

class FooterGroupModel extends Model
{
    protected $table         = 'footer_groups';
    protected $primaryKey    = 'id';
    protected $useTimestamps = true;
    protected $allowedFields = ['title', 'sort_order'];
}
