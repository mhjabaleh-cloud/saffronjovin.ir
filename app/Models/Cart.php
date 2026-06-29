<?php

namespace App\Models;

use App\Core\Model;
use App\Core\Session;

class Cart extends Model
{
    protected string $table = 'carts';
    
    /**
     * دریافت یا ایجاد سبد خرید
     */
    public function getOrCreate(): array
    {
        $sessionId = Session::getCartId();
        
        $cart = $this->findBy('session_id', $sessionId);
        
        if (!$cart) {
            $id = $this->create([
                'session_id' => $sessionId,
                'status' => 'active',
                'created_at' => date('Y-m-d H:i:s'),
            ]);
            $cart = $this->find($id);
        }
        
        return $cart;
    }
    
    /**
     * دریافت آیتم‌های سبد خرید
     */
    public function getItems(int $cartId): array
    {
        $sql = "SELECT ci.*, v.sku, v.options_json, v.price as variant_price, v.weight_gr,
                       p.title as product_title, p.slug as product_slug,
                       (SELECT url FROM product_images WHERE product_id = p.id ORDER BY sort LIMIT 1) as image
                FROM cart_items ci
                JOIN variants v ON ci.variant_id = v.id
                JOIN products p ON v.product_id = p.id
                WHERE ci.cart_id = :cart_id";
        
        return $this->query($sql, ['cart_id' => $cartId]);
    }
    
    /**
     * افزودن آیتم
     */
    public function addItem(int $cartId, int $variantId, int $qty, int $unitPrice): int
    {
        // بررسی وجود آیتم
        $sql = "SELECT * FROM cart_items WHERE cart_id = :cart_id AND variant_id = :variant_id LIMIT 1";
        $existing = $this->queryOne($sql, [
            'cart_id' => $cartId,
            'variant_id' => $variantId,
        ]);
        
        if ($existing) {
            // بروزرسانی تعداد
            $sql = "UPDATE cart_items SET qty = qty + :qty WHERE id = :id";
            $this->db->query($sql, ['qty' => $qty, 'id' => $existing['id']]);
            return $existing['id'];
        }
        
        // افزودن آیتم جدید
        return $this->db->insert('cart_items', [
            'cart_id' => $cartId,
            'variant_id' => $variantId,
            'qty' => $qty,
            'unit_price' => $unitPrice,
        ]);
    }
    
    /**
     * بروزرسانی تعداد آیتم
     */
    public function updateItemQty(int $itemId, int $qty): void
    {
        $sql = "UPDATE cart_items SET qty = :qty WHERE id = :id";
        $this->db->query($sql, ['qty' => $qty, 'id' => $itemId]);
    }
    
    /**
     * حذف آیتم
     */
    public function removeItem(int $itemId): void
    {
        $this->db->delete('cart_items', 'id = :id', ['id' => $itemId]);
    }
    
    /**
     * پاکسازی سبد
     */
    public function clearCart(int $cartId): void
    {
        $this->db->delete('cart_items', 'cart_id = :cart_id', ['cart_id' => $cartId]);
    }
    
    /**
     * محاسبه جمع کل
     */
    public function getTotal(int $cartId): int
    {
        $sql = "SELECT SUM(qty * unit_price) as total FROM cart_items WHERE cart_id = :cart_id";
        $result = $this->queryOne($sql, ['cart_id' => $cartId]);
        return (int) ($result['total'] ?? 0);
    }
    
    /**
     * شمارش آیتم‌ها
     */
    public function countItems(int $cartId): int
    {
        $sql = "SELECT SUM(qty) as count FROM cart_items WHERE cart_id = :cart_id";
        $result = $this->queryOne($sql, ['cart_id' => $cartId]);
        return (int) ($result['count'] ?? 0);
    }
}
