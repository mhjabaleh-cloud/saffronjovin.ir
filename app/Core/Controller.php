<?php

namespace App\Core;

/**
 * کنترلر پایه
 */
abstract class Controller
{
    protected Database $db;
    
    public function __construct()
    {
        $this->db = Database::getInstance();
    }
    
    /**
     * رندر View
     */
    protected function view(string $view, array $data = [], string $layout = 'main'): void
    {
        View::render($view, $data, $layout);
    }
    
    /**
     * ارسال JSON
     */
    protected function json(array $data, int $status = 200): void
    {
        http_response_code($status);
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode($data, JSON_UNESCAPED_UNICODE);
        exit;
    }
    
    /**
     * ریدایرکت
     */
    protected function redirect(string $url): void
    {
        header('Location: ' . $url);
        exit;
    }
    
    /**
     * دریافت داده POST
     */
    protected function input(string $key = null, $default = null)
    {
        $data = $_POST;
        
        // اگر JSON body باشد
        $contentType = $_SERVER['CONTENT_TYPE'] ?? '';
        if (strpos($contentType, 'application/json') !== false) {
            $data = json_decode(file_get_contents('php://input'), true) ?? [];
        }
        
        if ($key === null) {
            return $data;
        }
        
        return $data[$key] ?? $default;
    }
    
    /**
     * بررسی CSRF token
     */
    protected function validateCsrf(): bool
    {
        $token = $this->input('_token') ?? $_SERVER['HTTP_X_CSRF_TOKEN'] ?? '';
        return CSRF::validate($token);
    }
}
