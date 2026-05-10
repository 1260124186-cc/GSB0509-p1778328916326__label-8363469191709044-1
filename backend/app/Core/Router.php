<?php
/**
 * 路由处理类
 * 
 * 简单的路由分发器
 */

namespace App\Core;

class Router
{
    private array $routes = [];

    /**
     * 注册 GET 路由
     */
    public function get(string $path, callable $handler): void
    {
        $this->routes['GET'][$path] = $handler;
    }

    /**
     * 注册 POST 路由
     */
    public function post(string $path, callable $handler): void
    {
        $this->routes['POST'][$path] = $handler;
    }

    /**
     * 分发请求
     */
    public function dispatch(): void
    {
        $method = $_SERVER['REQUEST_METHOD'];
        $uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);

        // 移除末尾斜杠
        $uri = rtrim($uri, '/') ?: '/';

        // 查找匹配的路由
        if (isset($this->routes[$method][$uri])) {
            call_user_func($this->routes[$method][$uri]);
            return;
        }

        // 尝试匹配动态路由
        foreach ($this->routes[$method] ?? [] as $route => $handler) {
            $pattern = preg_replace('/\{(\w+)\}/', '(?P<$1>[^/]+)', $route);
            $pattern = '#^' . $pattern . '$#';

            if (preg_match($pattern, $uri, $matches)) {
                // 过滤出命名参数
                $params = array_filter($matches, 'is_string', ARRAY_FILTER_USE_KEY);
                call_user_func_array($handler, $params);
                return;
            }
        }

        // 404 Not Found
        http_response_code(404);
        echo "页面未找到";
    }
}
