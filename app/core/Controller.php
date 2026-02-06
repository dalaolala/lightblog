<?php

namespace App\Core;

/**
 * 基础控制器类
 */
abstract class Controller
{
    protected $db;
    protected $viewPath;

    public function __construct()
    {
        $this->db = Database::getInstance();
        $this->viewPath = __DIR__ . '/../views/';
    }

    /**
     * 渲染视图
     */
    protected function render(string $view, array $data = []): void
    {
        extract($data);
        
        $viewFile = $this->viewPath . $view . '.php';
        
        if (!file_exists($viewFile)) {
            throw new \RuntimeException("视图文件不存在: {$viewFile}");
        }
        
        require $viewFile;
    }

    /**
     * 返回JSON响应
     */
    protected function json(array $data, int $statusCode = 200): void
    {
        http_response_code($statusCode);
        header('Content-Type: application/json');
        echo json_encode($data, JSON_UNESCAPED_UNICODE);
        exit;
    }

    /**
     * 重定向
     */
    protected function redirect(string $url): void
    {
        header('Location: ' . $url);
        exit;
    }

    /**
     * 获取POST数据
     */
    protected function getPost(string $key = null, $default = null)
    {
        if ($key === null) {
            return $_POST;
        }
        
        return $_POST[$key] ?? $default;
    }

    /**
     * 获取GET数据
     */
    protected function getQuery(string $key = null, $default = null)
    {
        if ($key === null) {
            return $_GET;
        }
        
        return $_GET[$key] ?? $default;
    }

    /**
     * 验证CSRF令牌
     */
    protected function validateCsrf(): bool
    {
        $token = $this->getPost('csrf_token');
        return isset($_SESSION['csrf_token']) && hash_equals($_SESSION['csrf_token'], $token);
    }

    /**
     * 生成CSRF令牌
     */
    protected function generateCsrfToken(): string
    {
        if (empty($_SESSION['csrf_token'])) {
            $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
        }
        return $_SESSION['csrf_token'];
    }
}