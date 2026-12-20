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
        return $this->orderBy('id', 'DESC')->findAll(12);
    }
    
}