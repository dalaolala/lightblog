<?php

namespace App\Core;

/**
 * 简单路由分发器
 */
class Router
{
    private $routes = [];
    private $basePath = '';

    public function __construct(string $basePath = '')
    {
        $this->basePath = $basePath;
    }

    /**
     * 添加路由
     */
    public function add(string $method, string $path, callable $handler): void
    {
        $this->routes[] = [
            'method' => strtoupper($method),
            'path' => $this->basePath . $path,
            'handler' => $handler
        ];
    }

    /**
     * 添加GET路由
     */
    public function get(string $path, callable $handler): void
    {
        $this->add('GET', $path, $handler);
    }

    /**
     * 添加POST路由
     */
    public function post(string $path, callable $handler): void
    {
        $this->add('POST', $path, $handler);
    }

    /**
     * 分发请求
     */
    public function dispatch(): void
    {
        $requestMethod = $_SERVER['REQUEST_METHOD'] ?? 'GET';
        $requestUri = $_SERVER['REQUEST_URI'] ?? '/';
        
        // 移除查询字符串
        if (($pos = strpos($requestUri, '?')) !== false) {
            $requestUri = substr($requestUri, 0, $pos);
        }

        foreach ($this->routes as $route) {
            if ($route['method'] === $requestMethod && $this->matchPath($route['path'], $requestUri)) {
                call_user_func($route['handler']);
                return;
            }
        }

        // 未找到路由
        http_response_code(404);
        echo "404 - 页面未找到";
    }

    /**
     * 匹配路径（支持简单参数）
     */
    private function matchPath(string $routePath, string $requestUri): bool
    {
        // 精确匹配
        if ($routePath === $requestUri) {
            return true;
        }

        // 简单参数匹配，如 /post/{id}
        $routePattern = preg_replace('/\{[^}]+\}/', '([^/]+)', $routePath);
        $routePattern = str_replace('/', '\/', $routePattern);
        
        if (preg_match('/^' . $routePattern . '$/', $requestUri, $matches)) {
            // 提取参数
            preg_match_all('/\{([^}]+)\}/', $routePath, $paramNames);
            
            for ($i = 0; $i < count($paramNames[1]); $i++) {
                $_GET[$paramNames[1][$i]] = $matches[$i + 1];
            }
            
            return true;
        }

        return false;
    }
}