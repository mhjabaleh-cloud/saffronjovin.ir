<?php
/**
 * Autoloader - PSR-4 Compatible
 * لود خودکار کلاس‌ها
 */

spl_autoload_register(function ($class) {
    // نگاشت namespace به پوشه
    $prefixes = [
        'App\\' => BASE_PATH . '/app/',
    ];
    
    foreach ($prefixes as $prefix => $baseDir) {
        $len = strlen($prefix);
        
        if (strncmp($prefix, $class, $len) !== 0) {
            continue;
        }
        
        $relativeClass = substr($class, $len);
        $file = $baseDir . str_replace('\\', '/', $relativeClass) . '.php';
        
        if (file_exists($file)) {
            require $file;
            return true;
        }
    }
    
    return false;
});
