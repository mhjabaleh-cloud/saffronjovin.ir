<?php

namespace App\Core;

/**
 * روتر - مدیریت مسیرها
 */
class Router
{
    protected array $routes = [];
    protected array $middlewares = [];
    
    /**
     * ثبت روت GET
     */
    public function get(string $path, string $action, array $middleware = []): self
    {
        return $this->addRoute('GET', $path, $action, $middleware);
    }
    
    /**
     * ثبت روت POST
     */
    public function post(string $path, string $action, array $middleware = []): self
    {
        return $this->addRoute('POST', $path, $action, $middleware);
    }
    
    /**
     * افزودن روت
     */
    protected function addRoute(string $method, string $path, string $action, array $middleware = []): self
    {
        $this->routes[] = [
            'method' => $method,
            'path' => $path,
            'action' => $action,
            'middleware' => $middleware,
        ];
        return $this;
    }
    
    /**
     * یافتن و اجرای روت
     */
    public function dispatch(string $method, string $url): void
    {
        foreach ($this->routes as $route) {
            if ($route['method'] !== $method) {
                continue;
            }
            
            $pattern = $this->convertToRegex($route['path']);
            
            if (preg_match($pattern, $url, $matches)) {
                // حذف match کامل
                array_shift($matches);
                
                // اجرای middleware
                foreach ($route['middleware'] as $middlewareClass) {
                    $middleware = new $middlewareClass();
                    if (!$middleware->handle()) {
                        return;
                    }
                }
                
                // فراخوانی controller@method
                $this->callAction($route['action'], $matches);
                return;
            }
        }
        
        // روت یافت نشد
        throw new \Exception('صفحه مورد نظر یافت نشد', 404);
    }
    
    /**
     * تبدیل مسیر به regex
     */
    protected function convertToRegex(string $path): string
    {
        // تبدیل {param} به گروه capture
        $pattern = preg_replace('/\{([a-zA-Z_]+)\}/', '([^/]+)', $path);
        return '#^' . $pattern . '$#';
    }
    
    /**
     * فراخوانی Controller@method
     */
    protected function callAction(string $action, array $params): void
    {
        [$controllerName, $methodName] = explode('@', $action);
        
        $controllerClass = "App\\Controllers\\{$controllerName}";
        
        if (!class_exists($controllerClass)) {
            throw new \Exception("Controller not found: {$controllerClass}");
        }
        
        $controller = new $controllerClass();
        
        if (!method_exists($controller, $methodName)) {
            throw new \Exception("Method not found: {$methodName}");
        }
        
        call_user_func_array([$controller, $methodName], $params);
    }
}
