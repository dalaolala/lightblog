<?php

/**
 * 前台入口文件
 */

// 设置错误报告
ini_set('display_errors', 1);
error_reporting(E_ALL);

// 设置时区
date_default_timezone_set('Asia/Shanghai');

// 自动加载类
spl_autoload_register(function ($className) {
    // 移除命名空间中的 "App\" 前缀
    $className = str_replace('App\\', '', $className);
    $file = __DIR__ . '/../app/' . str_replace('\\', '/', $className) . '.php';
    
    // 调试信息：输出加载的文件路径
    if (ini_get('display_errors')) {
        error_log("Trying to load class: {$className}");
        error_log("File path: {$file}");
        error_log("File exists: " . (file_exists($file) ? 'YES' : 'NO'));
    }
    
    if (file_exists($file)) {
        require $file;
    } else {
        throw new Exception("Class file not found: {$file}");
    }
});

// 启动Session
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// 检查是否需要进行安装
use App\Core\Installer;

try {
    if (Installer::needsInstallation()) {
        // 重定向到安装页面
        header('Location: /install.php');
        exit;
    }
} catch (Exception $e) {
    // 如果检查安装状态失败，也重定向到安装页面
    header('Location: /install.php');
    exit;
}

// 初始化路由
use App\Core\Router;
use App\Controllers\FrontController;

$router = new Router();
$controller = new FrontController();

// 定义路由
$router->get('/', function() use ($controller) {
    $controller->index();
});

$router->get('/post/{id}', function() use ($controller) {
    $controller->post();
});

$router->get('/category/{id}', function() use ($controller) {
    $controller->category();
});

$router->post('/comment/submit', function() use ($controller) {
    $controller->submitComment();
});

// 处理请求
try {
    $router->dispatch();
} catch (Exception $e) {
    http_response_code(500);
    echo "服务器内部错误: " . $e->getMessage();
    if (ini_get('display_errors')) {
        echo "<pre>" . $e->getTraceAsString() . "</pre>";
    }
}