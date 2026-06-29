<?php

namespace App\Models;

use App\Core\Model;

class Category extends Model
{
    protected string $table = 'categories';
    
    /**
     * دریافت همه دسته‌ها مرتب شده
     */
    public function getAllSorted(): array
    {
        return $this->all('sort ASC');
    }
    
    /**
     * یافتن با slug
     */
    public function findBySlug(string $slug): ?array
    {
        return $this->findBy('slug', $slug);
    }
    
    /**
     * دریافت زیردسته‌ها
     */
    public function getChildren(int $parentId): array
    {
        return $this->where('parent_id', $parentId, 'sort ASC');
    }
    
    /**
     * شمارش محصولات دسته
     */
    public function countProducts(int $categoryId): int
    {
        $sql = "SELECT COUNT(*) as count FROM product_category WHERE category_id = :id";
        $result = $this->queryOne($sql, ['id' => $categoryId]);
        return (int) ($result['count'] ?? 0);
    }
}
