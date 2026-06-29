<?php

namespace App\Core;

/**
 * محافظت CSRF
 */
class CSRF
{
    /**
     * تولید یا دریافت توکن
     */
    public static function token(): string
    {
        if (!isset($_SESSION['csrf_token'])) {
            $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
        }
        return $_SESSION['csrf_token'];
    }
    
    /**
     * تولید فیلد hidden
     */
    public static function field(): string
    {
        $token = self::token();
        return '<input type="hidden" name="_token" value="' . $token . '">';
    }
    
    /**
     * اعتبارسنجی توکن
     */
    public static function validate(string $token): bool
    {
        if (!isset($_SESSION['csrf_token'])) {
            return false;
        }
        return hash_equals($_SESSION['csrf_token'], $token);
    }
    
    /**
     * بازسازی توکن
     */
    public static function regenerate(): string
    {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
        return $_SESSION['csrf_token'];
    }
}
