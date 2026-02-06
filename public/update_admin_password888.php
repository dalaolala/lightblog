<?php
// 直接更新管理员密码脚本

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
    
    echo "开始修复管理员密码...\n";
    
    // 检查admin用户是否存在
    $user = $db->fetch("SELECT * FROM users WHERE username = 'admin'");
    if (!$user) {
        echo "未找到admin用户，创建新用户...\n";
        
        // 创建admin用户
        $passwordHash = password_hash('admin123', PASSWORD_DEFAULT);
        $db->execute(
            "INSERT INTO users (username, email, password_hash, display_name, role) VALUES (?, ?, ?, ?, 'admin')",
            ['admin', 'admin@blog.com', $passwordHash, '系统管理员']
        );
        
        echo "✓ 已创建admin用户，密码: admin123\n";
    } else {
        echo "找到admin用户，更新密码...\n";
        
        // 更新密码
        $passwordHash = password_hash('admin123', PASSWORD_DEFAULT);
        $db->execute(
            "UPDATE users SET password_hash = ? WHERE username = 'admin'",
            [$passwordHash]
        );
        
        echo "✓ 已更新admin用户密码: admin123\n";
    }
    
    // 验证密码
    $updatedUser = $db->fetch("SELECT * FROM users WHERE username = 'admin'");
    if (password_verify('admin123', $updatedUser['password_hash'])) {
        echo "✓ 密码验证成功！\n";
        echo "现在可以使用用户名: admin 密码: admin123 登录系统\n";
    } else {
        echo "✗ 密码验证失败，请联系技术支持\n";
    }
    
} catch (Exception $e) {
    echo "错误: " . $e->getMessage() . "\n";
}
?>