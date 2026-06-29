<?php

namespace App\Core;

/**
 * موتور View
 */
class View
{
    /**
     * رندر view با layout
     */
    public static function render(string $view, array $data = [], string $layout = 'main'): void
    {
        // استخراج متغیرها
        extract($data);
        
        // مسیر view
        $viewPath = BASE_PATH . '/app/Views/' . str_replace('.', '/', $view) . '.php';
        
        if (!file_exists($viewPath)) {
            throw new \Exception("View not found: {$view}");
        }
        
        // بافر محتوای view
        ob_start();
        require $viewPath;
        $content = ob_get_clean();
        
        // اگر layout داریم
        if ($layout) {
            $layoutPath = BASE_PATH . '/app/Views/layouts/' . $layout . '.php';
            if (file_exists($layoutPath)) {
                require $layoutPath;
            } else {
                echo $content;
            }
        } else {
            echo $content;
        }
    }
    
    /**
     * رندر partial
     */
    public static function partial(string $partial, array $data = []): void
    {
        extract($data);
        
        $partialPath = BASE_PATH . '/app/Views/partials/' . $partial . '.php';
        
        if (file_exists($partialPath)) {
            require $partialPath;
        }
    }
    
    /**
     * escape برای XSS
     */
    public static function e($value): string
    {
        return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
    }
}
