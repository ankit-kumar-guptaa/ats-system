<?php
class Router {
    private $routes = [];
    private $baseUrl;
    
    public function __construct($baseUrl = '') {
        $this->baseUrl = rtrim($baseUrl, '/');
    }
    
    public function add($method, $path, $controller, $action) {
        $this->routes[] = [
            'method' => strtoupper($method),
            'path' => $path,
            'controller' => $controller,
            'action' => $action
        ];
    }
    
    public function get($path, $controller, $action) {
        $this->add('GET', $path, $controller, $action);
    }
    
    public function post($path, $controller, $action) {
        $this->add('POST', $path, $controller, $action);
    }
    
    public function dispatch() {
        $requestMethod = $_SERVER['REQUEST_METHOD'];
        $requestUri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
        
        // Remove base path from URI
        if ($this->baseUrl) {
            $requestUri = str_replace($this->baseUrl, '', $requestUri);
        }
        
        $requestUri = '/' . trim($requestUri, '/');
        if ($requestUri === '/') {
            $requestUri = '/';
        }
        
        foreach ($this->routes as $route) {
            // Convert route path pattern to regex
            $pattern = preg_replace('/\{([a-zA-Z0-9_]+)\}/', '([^/]+)', $route['path']);
            $pattern = '#^' . $pattern . '$#';
            
            if ($route['method'] === $requestMethod && preg_match($pattern, $requestUri, $matches)) {
                // Remove the full match
                array_shift($matches);
                
                // Extract parameter names from route path
                preg_match_all('/\{([a-zA-Z0-9_]+)\}/', $route['path'], $paramNames);
                $paramNames = $paramNames[1];
                
                // Combine parameter names with values
                $params = [];
                foreach ($paramNames as $index => $name) {
                    if (isset($matches[$index])) {
                        $params[] = $matches[$index];
                    }
                }
                
                $controllerFile = BASE_PATH . '/controllers/' . $route['controller'] . '.php';
                if (file_exists($controllerFile)) {
                    require_once $controllerFile;
                    $controller = new $route['controller']();
                    $action = $route['action'];
                    
                    if (method_exists($controller, $action)) {
                        // Call with indexed parameters, not named
                        call_user_func_array([$controller, $action], $params);
                        return;
                    }
                }
            }
        }
        
        // 404 Not Found
        http_response_code(404);
        echo "<!DOCTYPE html>
        <html>
        <head>
            <title>404 - Page Not Found</title>
            <link href='https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css' rel='stylesheet'>
        </head>
        <body class='bg-light d-flex align-items-center justify-content-center' style='min-height: 100vh;'>
            <div class='text-center'>
                <h1 class='display-1 fw-bold text-danger'>404</h1>
                <h3 class='mb-3'>Page Not Found</h3>
                <p class='text-muted mb-4'>The page you're looking for doesn't exist.</p>
                <a href='" . BASE_URL . "' class='btn btn-primary'>Go to Home</a>
            </div>
        </body>
        </html>";
    }
}
