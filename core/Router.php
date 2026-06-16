<?php
/**
 * GAMS - Simple Router
 * Clean URL routing with middleware support.
 */

class Router {
    private array $routes = [];
    private array $middlewares = [];
    private string $basePath;

    public function __construct(string $basePath = '') {
        $this->basePath = rtrim($basePath, '/');
    }

    public function get(string $path, $handler, array $middleware = []): self {
        return $this->addRoute('GET', $path, $handler, $middleware);
    }

    public function post(string $path, $handler, array $middleware = []): self {
        return $this->addRoute('POST', $path, $handler, $middleware);
    }

    public function middleware(string $name, callable $fn): self {
        $this->middlewares[$name] = $fn;
        return $this;
    }

    private function addRoute(string $method, string $path, $handler, array $middleware): self {
        $this->routes[] = [
            'method'     => $method,
            'path'       => $path,
            'handler'    => $handler,
            'middleware'  => $middleware,
        ];
        return $this;
    }

    public function dispatch(): void {
        $method = $_SERVER['REQUEST_METHOD'];
        $uri    = $this->getUri();

        foreach ($this->routes as $route) {
            if ($route['method'] !== $method) continue;

            $pattern = $this->pathToRegex($route['path']);
            if (preg_match($pattern, $uri, $matches)) {
                $params = array_filter($matches, 'is_string', ARRAY_FILTER_USE_KEY);

                // Run middleware
                foreach ($route['middleware'] as $mw) {
                    if (isset($this->middlewares[$mw])) {
                        $result = call_user_func($this->middlewares[$mw]);
                        if ($result === false) return;
                    }
                }

                // Call handler
                $handler = $route['handler'];
                if (is_array($handler)) {
                    [$class, $method] = $handler;
                    $obj = new $class();
                    call_user_func([$obj, $method], ...array_values($params));
                } elseif (is_callable($handler)) {
                    call_user_func($handler, ...array_values($params));
                }
                return;
            }
        }

        // 404
        http_response_code(404);
        $config = require GAMS_ROOT . '/config/app.php';
        $appUrl = $config['app_url'];
        $lang = Session::get('user_lang', 'en');
        $t = loadLang($lang);
        $title = '404 Not Found';
        require GAMS_ROOT . '/views/errors/404.php';
    }

    private function getUri(): string {
        $uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
        $uri = rawurldecode($uri);
        if ($this->basePath && str_starts_with($uri, $this->basePath)) {
            $uri = substr($uri, strlen($this->basePath));
        }
        $uri = '/' . trim($uri, '/');
        return $uri === '' ? '/' : $uri;
    }

    private function pathToRegex(string $path): string {
        $pattern = preg_replace('/\{(\w+)\}/', '(?P<$1>[^/]+)', $path);
        return '#^' . $pattern . '$#';
    }
}
