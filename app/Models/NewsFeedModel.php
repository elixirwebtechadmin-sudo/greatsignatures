<?php
namespace App\Models;

use CodeIgniter\Model;

class NewsFeedModel extends Model
{
    protected $table            = 'news_feed';
    protected $primaryKey       = 'id';
    protected $allowedFields    = [
        'title', 'link', 'guid', 'description',
        'pub_date', 'category', 'source', 'image_url'
    ];
    protected $useTimestamps    = false;

    public function guidExists(string $guid): bool
    {
        return $this->where('guid', $guid)->countAllResults() > 0;
    }
    
    public function getAll()
    {
        return $this->orderBy('pub_date', 'DESC')->orderBy('id', 'DESC')->findAll(12);
    }

    /** Newest headlines of one category, for the nav menu */
    public function getLatest(string $category, int $limit = 5): array
    {
        return $this->where('category', $category)->orderBy('pub_date', 'DESC')->orderBy('id', 'DESC')->findAll($limit);
    }
    
}