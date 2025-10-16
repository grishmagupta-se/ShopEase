<?php
namespace App\Services;

class Router
{
    protected $routes = [];
    
    public function get($route, $handler)
    {
        // Convert route parameters like {token} to regex pattern
        $pattern = preg_replace('/{([a-zA-Z0-9_]+)}/', '(?P<$1>[^/]+)', $route);
        $pattern = "#^{$pattern}$#";
        
        $this->routes['GET'][$pattern] = $handler;
    }
    
    public function post($uri, $controller)
    {
        $this->routes['POST'][$uri] = $controller;
    }
    
    // Add this route in your routes definition
    public function addRoute($method, $uri, $handler)
    {
        $this->routes[$method][$uri] = $handler;
    }
    
    public function dispatch($uri)
    {
        $method = $_SERVER['REQUEST_METHOD'];
        
        // Remove query string from URI if present
        if (strpos($uri, '?') !== false) {
            $uri = substr($uri, 0, strpos($uri, '?'));
        }
        
        // Remove trailing slash if present
        $uri = rtrim($uri, '/');
        
        // Add leading slash if not present
        if (substr($uri, 0, 1) !== '/') {
            $uri = '/' . $uri;
        }
        
        // Check for exact route match
        if (isset($this->routes[$method][$uri])) {
            $controller = $this->routes[$method][$uri];
            
            // If controller is an array [ControllerClass, method]
            if (is_array($controller)) {
                list($class, $method) = $controller;
                $controllerClass = "App\\Controllers\\$class";
                $controller = new $controllerClass();
                return $controller->$method();
            }
            
            return;
        }
        
        // Check for dynamic routes with parameters
        foreach ($this->routes[$method] as $pattern => $handler) {
            if (preg_match($pattern, $uri, $matches)) {
                // Extract named parameters
                $params = array_filter($matches, function ($key) {
                    return !is_numeric($key);
                }, ARRAY_FILTER_USE_KEY);
                
                // Call handler with parameters
                return $this->callHandler($handler, $params);
            }
        }
        
        // Route not found
        header("HTTP/1.0 404 Not Found");
        echo '404 Not Found';
        exit;
    }
    
    protected function callHandler($handler, $params)
    {
        if (is_array($handler)) {
            list($class, $method) = $handler;
            $controllerClass = "App\\Controllers\\$class";
            $controller = new $controllerClass();
            return $controller->$method(...array_values($params));
        }
        
        return;
    }
}


