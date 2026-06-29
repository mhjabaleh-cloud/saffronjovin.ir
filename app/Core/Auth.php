<?php

namespace App\Core;

use App\Models\User;

/**
 * احراز هویت
 */
class Auth
{
    /**
     * بررسی لاگین بودن کاربر
     */
    public static function check(): bool
    {
        return isset($_SESSION['user_id']);
    }
    
    /**
     * دریافت کاربر فعلی
     */
    public static function user(): ?array
    {
        if (!self::check()) {
            return null;
        }
        
        $userModel = new User();
        return $userModel->find($_SESSION['user_id']);
    }
    
    /**
     * دریافت ID کاربر
     */
    public static function id(): ?int
    {
        return $_SESSION['user_id'] ?? null;
    }
    
    /**
     * لاگین کاربر
     */
    public static function login(array $user): void
    {
        Session::regenerate();
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['user_role'] = $user['role'];
    }
    
    /**
     * خروج کاربر
     */
    public static function logout(): void
    {
        unset($_SESSION['user_id']);
        unset($_SESSION['user_role']);
        Session::regenerate();
    }
    
    /**
     * بررسی ادمین بودن
     */
    public static function isAdmin(): bool
    {
        return ($_SESSION['user_role'] ?? '') === 'admin';
    }
    
    /**
     * تلاش برای لاگین
     */
    public static function attempt(string $email, string $password): bool
    {
        $userModel = new User();
        $user = $userModel->findBy('email', $email);
        
        if (!$user) {
            return false;
        }
        
        if (!password_verify($password, $user['password_hash'])) {
            return false;
        }
        
        self::login($user);
        return true;
    }
}
