<?php

/**
 * توابع کمکی فارسی
 */

/**
 * تبدیل اعداد به فارسی
 */
function to_persian_num($number): string
{
    $persian = ['۰', '۱', '۲', '۳', '۴', '۵', '۶', '۷', '۸', '۹'];
    $english = ['0', '1', '2', '3', '4', '5', '6', '7', '8', '9'];
    return str_replace($english, $persian, (string) $number);
}

/**
 * تبدیل اعداد فارسی به انگلیسی
 */
function to_english_num(string $number): string
{
    $persian = ['۰', '۱', '۲', '۳', '۴', '۵', '۶', '۷', '۸', '۹'];
    $english = ['0', '1', '2', '3', '4', '5', '6', '7', '8', '9'];
    return str_replace($persian, $english, $number);
}

/**
 * فرمت قیمت با اعداد فارسی
 */
function format_price_fa(int $price): string
{
    return to_persian_num(number_format($price));
}

/**
 * تبدیل تاریخ میلادی به شمسی
 */
function to_jalali($timestamp = null, string $format = 'Y/m/d'): string
{
    if ($timestamp === null) {
        $timestamp = time();
    } elseif (is_string($timestamp)) {
        $timestamp = strtotime($timestamp);
    }
    
    $g_d = date('j', $timestamp);
    $g_m = date('n', $timestamp);
    $g_y = date('Y', $timestamp);
    
    $g_days_in_month = [31, 28, 31, 30, 31, 30, 31, 31, 30, 31, 30, 31];
    $j_days_in_month = [31, 31, 31, 31, 31, 31, 30, 30, 30, 30, 30, 29];
    
    $gy = $g_y - 1600;
    $gm = $g_m - 1;
    $gd = $g_d - 1;
    
    $g_day_no = 365 * $gy + (int)(($gy + 3) / 4) - (int)(($gy + 99) / 100) + (int)(($gy + 399) / 400);
    
    for ($i = 0; $i < $gm; ++$i) {
        $g_day_no += $g_days_in_month[$i];
    }
    
    if ($gm > 1 && (($gy % 4 == 0 && $gy % 100 != 0) || ($gy % 400 == 0))) {
        ++$g_day_no;
    }
    
    $g_day_no += $gd;
    
    $j_day_no = $g_day_no - 79;
    
    $j_np = (int)($j_day_no / 12053);
    $j_day_no = $j_day_no % 12053;
    
    $jy = 979 + 33 * $j_np + 4 * (int)($j_day_no / 1461);
    
    $j_day_no %= 1461;
    
    if ($j_day_no >= 366) {
        $jy += (int)(($j_day_no - 1) / 365);
        $j_day_no = ($j_day_no - 1) % 365;
    }
    
    for ($i = 0; $i < 11 && $j_day_no >= $j_days_in_month[$i]; ++$i) {
        $j_day_no -= $j_days_in_month[$i];
    }
    
    $jm = $i + 1;
    $jd = $j_day_no + 1;
    
    $result = str_replace('Y', $jy, $format);
    $result = str_replace('m', str_pad($jm, 2, '0', STR_PAD_LEFT), $result);
    $result = str_replace('d', str_pad($jd, 2, '0', STR_PAD_LEFT), $result);
    $result = str_replace('H', date('H', $timestamp), $result);
    $result = str_replace('i', date('i', $timestamp), $result);
    
    return to_persian_num($result);
}

/**
 * نام ماه شمسی
 */
function jalali_month_name(int $month): string
{
    $months = [
        1 => 'فروردین',
        2 => 'اردیبهشت',
        3 => 'خرداد',
        4 => 'تیر',
        5 => 'مرداد',
        6 => 'شهریور',
        7 => 'مهر',
        8 => 'آبان',
        9 => 'آذر',
        10 => 'دی',
        11 => 'بهمن',
        12 => 'اسفند',
    ];
    return $months[$month] ?? '';
}

/**
 * تاریخ نسبی (مثل: ۲ روز پیش)
 */
function relative_time($timestamp): string
{
    if (is_string($timestamp)) {
        $timestamp = strtotime($timestamp);
    }
    
    $diff = time() - $timestamp;
    
    if ($diff < 60) {
        return 'همین الان';
    } elseif ($diff < 3600) {
        $mins = (int)($diff / 60);
        return to_persian_num($mins) . ' دقیقه پیش';
    } elseif ($diff < 86400) {
        $hours = (int)($diff / 3600);
        return to_persian_num($hours) . ' ساعت پیش';
    } elseif ($diff < 604800) {
        $days = (int)($diff / 86400);
        return to_persian_num($days) . ' روز پیش';
    } else {
        return to_jalali($timestamp);
    }
}
