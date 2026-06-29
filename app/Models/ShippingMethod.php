<?php

namespace App\Models;

use App\Core\Model;

class ShippingMethod extends Model
{
    protected string $table = 'shipping_methods';
    
    /**
     * دریافت روش‌های فعال
     */
    public function getActive(): array
    {
        return $this->where('active', 1);
    }
    
    /**
     * یافتن با کد
     */
    public function findByCode(string $code): ?array
    {
        return $this->findBy('code', $code);
    }
    
    /**
     * محاسبه هزینه ارسال
     */
    public function calculateCost(string $code, int $totalWeight): int
    {
        $method = $this->findByCode($code);
        if (!$method) {
            return 0;
        }
        
        $calc = json_decode($method['calc_json'], true) ?? [];
        $baseFee = $calc['baseFee'] ?? 0;
        $perKg = $calc['perKg'] ?? 0;
        
        // تبدیل وزن به کیلوگرم
        $weightKg = ceil($totalWeight / 1000);
        
        return $baseFee + ($perKg * $weightKg);
    }
}
