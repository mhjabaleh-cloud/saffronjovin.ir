<?php

namespace App\Core;

/**
 * کلاس اصلی اپلیکیشن
 */
class App
{
    protected array $config;
    protected Router $router;
    
    public function __construct(array $config)
    {
        $this->config = $config;
        $this->router = new Router();
        
        // لود روت‌ها
        require BASE_PATH . '/config/routes.php';
    }
    
    /**
     * اجرای اپلیکیشن
     */
    public function run(): void
    {
        try {
            // دریافت URL
            $url = $_GET['url'] ?? '';
            $url = rtrim($url, '/');
            $method = $_SERVER['REQUEST_METHOD'];
            
            // یافتن و اجرای روت مناسب
            $this->router->dispatch($method, $url);
            
        } catch (\Exception $e) {
            $this->handleException($e);
        }
    }
    
    /**
     * دسترسی به روتر
     */
    public function getRouter(): Router
    {
        return $this->router;
    }
    
    /**
     * مدیریت خطاها
     */
    protected function handleException(\Exception $e): void
    {
        $code = $e->getCode() ?: 500;
        
        if ($code === 404) {
            http_response_code(404);
            View::render('errors/404', ['message' => $e->getMessage()]);
        } else {
            http_response_code(500);
            if ($this->config['debug'] ?? false) {
                echo '<h1>Error</h1>';
                echo '<p>' . htmlspecialchars($e->getMessage()) . '</p>';
                echo '<pre>' . htmlspecialchars($e->getTraceAsString()) . '</pre>';
            } else {
                View::render('errors/500');
            }
        }
    }
}
