<?php

namespace App\Models;

use App\Core\Model;

class Variant extends Model
{
    protected string $table = 'variants';
    
    /**
     * دریافت واریانت‌های محصول
     */
    public function getByProduct(int $productId): array
    {
        return $this->where('product_id', $productId, 'price ASC');
    }
    
    /**
     * یافتن با SKU
     */
    public function findBySku(string $sku): ?array
    {
        return $this->findBy('sku', $sku);
    }
    
    /**
     * بررسی موجودی
     */
    public function hasStock(int $variantId, int $qty = 1): bool
    {
        $variant = $this->find($variantId);
        return $variant && $variant['stock'] >= $qty;
    }
    
    /**
     * کاهش موجودی
     */
    public function decreaseStock(int $variantId, int $qty): bool
    {
        $sql = "UPDATE {$this->table} SET stock = stock - :qty WHERE id = :id AND stock >= :qty";
        $stmt = $this->db->query($sql, ['qty' => $qty, 'id' => $variantId]);
        return $stmt->rowCount() > 0;
    }
}
