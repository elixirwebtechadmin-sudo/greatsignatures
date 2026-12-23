<?php
namespace App\Models;

use CodeIgniter\Model;

class NewsFeedModel extends Model
{
    protected $table            = 'news_feed';
    protected $primaryKey       = 'id';
    protected $allowedFields    = [
        'title', 'link', 'guid', 'description',
        'pub_date', 'category', 'source', 'image_url', 'content'
    ];
    protected $useTimestamps    = false;

    /** Address of an article's own page on this site, e.g. /news/read/12/some-headline */
    public static function articlePath(array $article): string
    {
        $slug = strtolower((string) preg_replace('/[^A-Za-z0-9]+/', '-', $article['title']));
        $slug = trim(substr($slug, 0, 80), '-');

        return '/news/read/' . $article['id'] . ($slug !== '' ? '/' . $slug : '');
    }

    /** The title, summary and source columns (utf8) cannot store emoji */
    public static function withoutEmoji(string $text): string
    {
        return trim((string) preg_replace('/[\x{10000}-\x{10FFFF}]/u', '', $text));
    }

    public function guidExists(string $guid): bool
    {
        return $this->where('guid', $guid)->countAllResults() > 0;
    }

    /** Same story already saved, from this or another feed: same link or same headline */
    public function isDuplicate(string $link, string $title): bool
    {
        $title = mb_substr(self::withoutEmoji(html_entity_decode($title, ENT_QUOTES | ENT_HTML5, 'UTF-8')), 0, 500);
        return $this->groupStart()->where('link', $link)->orWhere('title', $title)->groupEnd()->countAllResults() > 0;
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