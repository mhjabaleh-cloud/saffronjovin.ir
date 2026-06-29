<?php

namespace App\Models;

use App\Core\Model;

class Order extends Model
{
    protected string $table = 'orders';
    
    /**
     * ایجاد سفارش
     */
    public function createOrder(array $data): int
    {
        $data['created_at'] = date('Y-m-d H:i:s');
        return $this->create($data);
    }
    
    /**
     * افزودن آیتم‌های سفارش
     */
    public function addItems(int $orderId, array $items): void
    {
        foreach ($items as $item) {
            $this->db->insert('order_items', [
                'order_id' => $orderId,
                'variant_id' => $item['variant_id'],
                'qty' => $item['qty'],
                'unit_price' => $item['unit_price'],
            ]);
        }
    }
    
    /**
     * دریافت آیتم‌های سفارش
     */
    public function getItems(int $orderId): array
    {
        $sql = "SELECT oi.*, v.sku, v.options_json, p.title as product_title
                FROM order_items oi
                JOIN variants v ON oi.variant_id = v.id
                JOIN products p ON v.product_id = p.id
                WHERE oi.order_id = :order_id";
        
        return $this->query($sql, ['order_id' => $orderId]);
    }
    
    /**
     * بروزرسانی وضعیت
     */
    public function updateStatus(int $orderId, string $status, ?string $refNo = null): void
    {
        $data = ['status' => $status];
        if ($refNo !== null) {
            $data['ref_no'] = $refNo;
        }
        $this->update($orderId, $data);
    }
    
    /**
     * دریافت سفارشات کاربر
     */
    public function getByUser(int $userId): array
    {
        return $this->where('user_id', $userId, 'created_at DESC');
    }
    
    /**
     * دریافت سفارشات اخیر
     */
    public function getRecent(int $limit = 10): array
    {
        $sql = "SELECT * FROM {$this->table} ORDER BY created_at DESC LIMIT :limit";
        return $this->db->fetchAll("SELECT * FROM {$this->table} ORDER BY created_at DESC LIMIT " . (int)$limit);
    }
}
