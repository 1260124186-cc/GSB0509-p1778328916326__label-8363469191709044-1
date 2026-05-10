<?php
/**
 * 基础控制器类
 * 
 * 提供视图渲染、重定向等通用方法
 */

namespace App\Core;

class Controller
{
    /**
     * 渲染视图
     * 
     * @param string $view 视图文件路径（相对于 Views 目录）
     * @param array $data 传递给视图的数据
     */
    protected function render(string $view, array $data = []): void
    {
        // 提取数据为变量
        extract($data);

        // 视图文件路径
        $viewPath = __DIR__ . '/../Views/' . $view . '.php';

        if (!file_exists($viewPath)) {
            error_log("视图文件不存在: " . $viewPath);
            die("视图文件不存在");
        }

        // 开启输出缓冲
        ob_start();
        require $viewPath;
        $content = ob_get_clean();

        echo $content;
    }

    /**
     * 渲染带布局的视图
     * 
     * @param string $view 视图文件路径
     * @param array $data 传递给视图的数据
     * @param string $layout 布局文件名
     */
    protected function renderWithLayout(string $view, array $data = [], string $layout = 'main'): void
    {
        extract($data);

        // 渲染内容视图
        $viewPath = __DIR__ . '/../Views/' . $view . '.php';
        if (!file_exists($viewPath)) {
            error_log("视图文件不存在: " . $viewPath);
            die("视图文件不存在");
        }

        ob_start();
        require $viewPath;
        $content = ob_get_clean();

        // 渲染布局
        $layoutPath = __DIR__ . '/../Views/layouts/' . $layout . '.php';
        if (!file_exists($layoutPath)) {
            error_log("布局文件不存在: " . $layoutPath);
            die("布局文件不存在");
        }

        require $layoutPath;
    }

    /**
     * 重定向
     */
    protected function redirect(string $url): void
    {
        header("Location: $url");
        exit;
    }

    /**
     * 返回 JSON 响应
     */
    protected function json(array $data, int $statusCode = 200): void
    {
        http_response_code($statusCode);
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode($data, JSON_UNESCAPED_UNICODE);
        exit;
    }

    /**
     * 获取 POST 数据
     */
    protected function getPost(string $key, $default = null)
    {
        return $_POST[$key] ?? $default;
    }

    /**
     * 获取 GET 数据
     */
    protected function getQuery(string $key, $default = null)
    {
        return $_GET[$key] ?? $default;
    }

    /**
     * 设置 Flash 消息
     */
    protected function setFlash(string $type, string $message): void
    {
        $_SESSION['flash'] = [
            'type' => $type,
            'message' => $message
        ];
    }

    /**
     * 获取并清除 Flash 消息
     */
    protected function getFlash(): ?array
    {
        $flash = $_SESSION['flash'] ?? null;
        unset($_SESSION['flash']);
        return $flash;
    }
}
