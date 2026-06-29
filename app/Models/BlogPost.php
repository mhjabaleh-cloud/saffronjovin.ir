<?php

namespace App\Models;

use App\Core\Model;

class BlogPost extends Model
{
    protected string $table = 'blog_posts';
    
    /**
     * دریافت مقالات منتشرشده
     */
    public function getPublished(): array
    {
        $sql = "SELECT * FROM {$this->table}
                WHERE published_at IS NOT NULL AND published_at <= NOW()
                ORDER BY published_at DESC";
        return $this->query($sql);
    }
    
    /**
     * یافتن با slug
     */
    public function findBySlug(string $slug): ?array
    {
        return $this->findBy('slug', $slug);
    }
    
    /**
     * دریافت مقالات اخیر
     */
    public function getRecent(int $limit = 5): array
    {
        $sql = "SELECT * FROM {$this->table}
                WHERE published_at IS NOT NULL
                ORDER BY published_at DESC LIMIT " . (int)$limit;
        return $this->query($sql);
    }
}
