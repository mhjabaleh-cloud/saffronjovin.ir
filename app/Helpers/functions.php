<?php

/**
 * توابع کمکی عمومی
 */

use App\Core\View;
use App\Core\CSRF;
use App\Core\Session;
use App\Core\Auth;

/**
 * تولید URL
 */
function url(string $path = ''): string
{
    $base = rtrim(dirname($_SERVER['SCRIPT_NAME']), '/');
    return $base . '/' . ltrim($path, '/');
}

/**
 * URL asset
 */
function asset(string $path): string
{
    return url('assets/' . ltrim($path, '/'));
}

/**
 * Escape متن
 */
function e($value): string
{
    return View::e($value);
}

/**
 * فیلد CSRF
 */
function csrf_field(): string
{
    return CSRF::field();
}

/**
 * توکن CSRF
 */
function csrf_token(): string
{
    return CSRF::token();
}

/**
 * ریدایرکت
 */
function redirect(string $url): void
{
    header('Location: ' . $url);
    exit;
}

/**
 * پیام Flash
 */
function flash(string $key, $value = null)
{
    return Session::flash($key, $value);
}

/**
 * کاربر فعلی
 */
function auth(): ?array
{
    return Auth::user();
}

/**
 * بررسی لاگین
 */
function is_logged_in(): bool
{
    return Auth::check();
}

/**
 * بررسی ادمین
 */
function is_admin(): bool
{
    return Auth::isAdmin();
}

/**
 * فرمت قیمت
 */
function format_price(int $price): string
{
    return number_format($price);
}

/**
 * محدود کردن متن
 */
function str_limit(string $text, int $limit = 100, string $end = '...'): string
{
    if (mb_strlen($text) <= $limit) {
        return $text;
    }
    return mb_substr($text, 0, $limit) . $end;
}

/**
 * تولید slug
 */
function slugify(string $text): string
{
    // حفظ حروف فارسی و انگلیسی و اعداد
    $text = preg_replace('/[^\p{L}\p{N}\s-]/u', '', $text);
    $text = preg_replace('/[\s-]+/', '-', $text);
    $text = trim($text, '-');
    return strtolower($text);
}

/**
 * خلاصه متن HTML
 */
function excerpt(string $html, int $limit = 150): string
{
    $text = strip_tags($html);
    return str_limit($text, $limit);
}

/**
 * تبدیل JSON به آرایه
 */
function json_decode_safe(?string $json): array
{
    if (empty($json)) {
        return [];
    }
    return json_decode($json, true) ?? [];
}

/**
 * دریافت تنظیمات
 */
function config(string $key, $default = null)
{
    static $config = [];
    
    if (empty($config)) {
        $config = require BASE_PATH . '/config/app.php';
    }
    
    $keys = explode('.', $key);
    $value = $config;
    
    foreach ($keys as $k) {
        if (!isset($value[$k])) {
            return $default;
        }
        $value = $value[$k];
    }
    
    return $value;
}

/**
 * Debug dump
 */
function dd(...$vars): void
{
    echo '<pre style="background:#1a1a1a;color:#fff;padding:20px;font-family:monospace;">';
    foreach ($vars as $var) {
        var_dump($var);
    }
    echo '</pre>';
    exit;
}
