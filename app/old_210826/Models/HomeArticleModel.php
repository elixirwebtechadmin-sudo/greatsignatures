<?php

namespace App\Models;

use CodeIgniter\Model;

class HomeArticleModel extends Model
{
    protected $table         = 'home_articles';
    protected $primaryKey    = 'id';
    protected $useTimestamps = true;
    protected $allowedFields = ['section', 'title', 'image', 'description', 'link_url', 'link_text', 'is_active', 'sort_order'];

    public function getSection(string $section)
    {
        return $this->where('section', $section)->where('is_active', 1)->orderBy('sort_order', 'ASC')->findAll();
    }
}
