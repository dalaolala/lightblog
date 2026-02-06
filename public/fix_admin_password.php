<?php
// 修复管理员密码脚本

// 设置错误报告
ini_set('display_errors', 1);
error_reporting(E_ALL);

// 设置时区
date_default_timezone_set('Asia/Shanghai');

// 自动加载类
spl_autoload_register(function ($className) {
    $className = str_replace('App\\', '', $className);
    $file = __DIR__ . '/../app/' . str_replace('\\', '/', $className) . '.php';
    
    if (file_exists($file)) {
        require $file;
    }
});

use App\Core\Database;

try {
    // 连接数据库
    $db = Database::getInstance();
    
    // 生成正确的密码哈希
    $password = 'admin123';
    $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
    
    echo "密码: {$password}\n";
    echo "新哈希值: {$hashedPassword}\n";
    
    // 验证哈希是否正确
    if (password_verify($password, $hashedPassword)) {
        echo "✓ 新哈希验证成功！\n";
    } else {
        echo "✗ 新哈希验证失败！\n";
        exit;
    }
    
    // 检查当前数据库中的密码哈希
    $currentUser = $db->fetch("SELECT * FROM users WHERE username = 'admin'");
    if (!$currentUser) {
        echo "✗ 未找到admin用户\n";
        exit;
    }
    
    echo "当前数据库中的哈希值: {$currentUser['password_hash']}\n";
    
    // 验证当前哈希值对应的密码
    if (password_verify($password, $currentUser['password_hash'])) {
        echo "✓ 当前哈希值正确\n";
    } else {
        echo "✗ 当前哈希值不正确，需要更新\n";
        
        // 更新密码
        $sql = "UPDATE users SET password_hash = ? WHERE username = 'admin'";
        $result = $db->execute($sql, [$hashedPassword]);
        
        if ($result) {
            echo "✓ 密码更新成功！\n";
            echo "现在可以使用用户名: admin 密码: admin123 登录\n";
        } else {
            echo "✗ 密码更新失败\n";
        }
    }
    
} catch (Exception $e) {
    echo "错误: " . $e->getMessage() . "\n";
}
?>