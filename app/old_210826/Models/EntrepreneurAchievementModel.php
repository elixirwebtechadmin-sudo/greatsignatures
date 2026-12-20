<?php

namespace App\Models;

use CodeIgniter\Model;

class EntrepreneurAchievementModel extends Model
{
    protected $table         = 'entrepreneur_achievements';
    protected $primaryKey    = 'id';
    protected $allowedFields = ['entrepreneur_id', 'badge_label', 'title', 'description', 'sort_order'];
}
