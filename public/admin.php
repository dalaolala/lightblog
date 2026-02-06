<?php

/**
 * 后台入口文件
 */

// 设置错误报告
ini_set('display_errors', 1);
error_reporting(E_ALL);

// 设置时区
date_default_timezone_set('Asia/Shanghai');

// 自动加载类
spl_autoload_register(function ($className) {
    // 移除命名空间中的 "App\\" 前缀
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

// 处理请求
use App\Core\Router;
use App\Controllers\AdminController;
use App\Controllers\AuthController;
use App\Controllers\SystemController;

try {
    $action = $_GET['action'] ?? 'dashboard';
    
    switch ($action) {
        case 'login':
            $controller = new AuthController();
            $controller->login();
            break;
            
        case 'authenticate':
            $controller = new AuthController();
            $controller->authenticate();
            break;
            
        case 'logout':
            $controller = new AuthController();
            $controller->logout();
            break;
            
        case 'dashboard':
            $controller = new AdminController();
            $controller->dashboard();
            break;
            
        case 'posts':
            $controller = new AdminController();
            $controller->posts();
            break;
            
        case 'edit-post':
            $controller = new AdminController();
            $controller->editPost();
            break;
            
        case 'save-post':
            $controller = new AdminController();
            $controller->savePost();
            break;
            
        case 'delete-post':
            $controller = new AdminController();
            $controller->deletePost();
            break;
            
        case 'categories':
            $controller = new AdminController();
            $controller->categories();
            break;
            
        case 'save-category':
            $controller = new AdminController();
            $controller->saveCategory();
            break;
            
        case 'delete-category':
            $controller = new AdminController();
            $controller->deleteCategory();
            break;
            
        case 'comments':
            $controller = new AdminController();
            $controller->comments();
            break;
            
        case 'approve-comment':
            $controller = new AdminController();
            $controller->approveComment();
            break;
            
        case 'delete-comment':
            $controller = new AdminController();
            $controller->deleteComment();
            break;
            
        case 'change-password':
            $controller = new AdminController();
            $controller->changePassword();
            break;
            
        case 'update-password':
            $controller = new AdminController();
            $controller->updatePassword();
            break;
            
        // 系统管理路由
        case 'settings':
            $controller = new SystemController();
            $controller->settings();
            break;
            
        case 'save-settings':
            $controller = new SystemController();
            $controller->saveSettings();
            break;
            
        case 'navigation':
            $controller = new SystemController();
            $controller->navigation();
            break;
            
        case 'save-navigation':
            $controller = new SystemController();
            $controller->saveNavigation();
            break;
            
        case 'delete-navigation':
            $controller = new SystemController();
            $controller->deleteNavigation();
            break;
            
        case 'links':
            $controller = new SystemController();
            $controller->links();
            break;
            
        case 'save-link':
            $controller = new SystemController();
            $controller->saveLink();
            break;
            
        case 'delete-link':
            $controller = new SystemController();
            $controller->deleteLink();
            break;
            
        case 'logs':
            $controller = new SystemController();
            $controller->logs();
            break;
            
        case 'cleanup-logs':
            $controller = new SystemController();
            $controller->cleanupLogs();
            break;
            
        case 'admin-users':
            $controller = new SystemController();
            $controller->adminUsers();
            break;
            
        default:
            http_response_code(404);
            echo "404 - 页面未找到";
            break;
    }
    
} catch (Exception $e) {
    http_response_code(500);
    echo "服务器内部错误: " . $e->getMessage();
    if (ini_get('display_errors')) {
        echo "<pre>" . $e->getTraceAsString() . "</pre>";
    }
}