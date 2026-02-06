<?php

/**
 * 博客系统安装入口文件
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
    
    if (file_exists($file)) {
        require $file;
    }
});

// 启动Session
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// 导入类
use App\Core\Installer;
use App\Controllers\InstallController;

// 检查是否已完成安装
try {
    // 如果已经安装完成且不是访问完成页面，则重定向到首页
    $currentStep = $_GET['step'] ?? 'welcome';
    if (!$currentStep && !Installer::needsInstallation() && $currentStep !== 'complete') {
        header('Location: /');
        exit;
    }
} catch (Exception $e) {
    // 忽略错误，继续显示安装界面
}

// 初始化控制器

$controller = new InstallController();

// 处理请求
try {
    $action = $_GET['action'] ?? '';
    
    if ($action === 'process') {
        $controller->process();
    } else {
        $controller->index();
    }
} catch (Exception $e) {
    http_response_code(500);
    echo "安装过程中出现错误: " . $e->getMessage();
    if (ini_get('display_errors')) {
        echo "<pre>" . $e->getTraceAsString() . "</pre>";
    }
}