<?php

namespace App\Core;

/**
 * مدیریت Session
 */
class Session
{
    /**
     * دریافت مقدار
     */
    public static function get(string $key, $default = null)
    {
        return $_SESSION[$key] ?? $default;
    }
    
    /**
     * تنظیم مقدار
     */
    public static function set(string $key, $value): void
    {
        $_SESSION[$key] = $value;
    }
    
    /**
     * حذف مقدار
     */
    public static function remove(string $key): void
    {
        unset($_SESSION[$key]);
    }
    
    /**
     * بررسی وجود کلید
     */
    public static function has(string $key): bool
    {
        return isset($_SESSION[$key]);
    }
    
    /**
     * پاکسازی کامل
     */
    public static function clear(): void
    {
        session_destroy();
        session_start();
    }
    
    /**
     * بازسازی ID
     */
    public static function regenerate(): void
    {
        session_regenerate_id(true);
    }
    
    /**
     * پیام Flash
     */
    public static function flash(string $key, $value = null)
    {
        if ($value === null) {
            // دریافت و حذف
            $val = $_SESSION['_flash'][$key] ?? null;
            unset($_SESSION['_flash'][$key]);
            return $val;
        }
        
        // تنظیم
        $_SESSION['_flash'][$key] = $value;
    }
    
    /**
     * دریافت شناسه سبد خرید
     */
    public static function getCartId(): string
    {
        if (!isset($_SESSION['cart_session_id'])) {
            $_SESSION['cart_session_id'] = 'cart_' . bin2hex(random_bytes(16));
        }
        return $_SESSION['cart_session_id'];
    }
}
