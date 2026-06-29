<?php

namespace App\Models;

use App\Core\Model;

class Product extends Model
{
    protected string $table = 'products';
    
    /**
     * یافتن با slug
     */
    public function findBySlug(string $slug): ?array
    {
        return $this->findBy('slug', $slug);
    }
    
    /**
     * دریافت محصولات فعال
     */
    public function getActive(): array
    {
        $sql = "SELECT * FROM {$this->table} WHERE status = 'active' ORDER BY id DESC";
        return $this->query($sql);
    }
    
    /**
     * دریافت محصولات دسته
     */
    public function getByCategory(int $categoryId): array
    {
        $sql = "SELECT p.* FROM {$this->table} p
                JOIN product_category pc ON p.id = pc.product_id
                WHERE pc.category_id = :category_id AND p.status = 'active'
                ORDER BY p.id DESC";
        return $this->query($sql, ['category_id' => $categoryId]);
    }
    
    /**
     * دریافت محصول با جزئیات کامل
     */
    public function getWithDetails(int $id): ?array
    {
        $product = $this->find($id);
        if (!$product) {
            return null;
        }
        
        // تصاویر
        $product['images'] = $this->query(
            "SELECT * FROM product_images WHERE product_id = :id ORDER BY sort ASC",
            ['id' => $id]
        );
        
        // واریانت‌ها
        $product['variants'] = $this->query(
            "SELECT * FROM variants WHERE product_id = :id ORDER BY price ASC",
            ['id' => $id]
        );
        
        // دسته‌بندی‌ها
        $product['categories'] = $this->query(
            "SELECT c.* FROM categories c
             JOIN product_category pc ON c.id = pc.category_id
             WHERE pc.product_id = :id",
            ['id' => $id]
        );
        
        return $product;
    }
    
    /**
     * جستجوی محصولات
     */
    public function search(string $query): array
    {
        $sql = "SELECT * FROM {$this->table}
                WHERE status = 'active' AND (title LIKE :q OR description LIKE :q)
                ORDER BY id DESC LIMIT 20";
        return $this->query($sql, ['q' => "%{$query}%"]);
    }
    
    /**
     * دریافت تصویر اصلی
     */
    public function getMainImage(int $productId): ?string
    {
        $sql = "SELECT url FROM product_images WHERE product_id = :id ORDER BY sort ASC LIMIT 1";
        $result = $this->queryOne($sql, ['id' => $productId]);
        return $result['url'] ?? null;
    }
    
    /**
     * دریافت حداقل قیمت
     */
    public function getMinPrice(int $productId): int
    {
        $sql = "SELECT MIN(price) as min_price FROM variants WHERE product_id = :id AND status = 'active'";
        $result = $this->queryOne($sql, ['id' => $productId]);
        return (int) ($result['min_price'] ?? 0);
    }
}
