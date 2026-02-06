<?php

/**
 * 重置安装状态脚本
 * 用于将系统恢复到未安装状态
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
    $file = __DIR__ . '/app/' . str_replace('\\', '/', $className) . '.php';
    
    if (file_exists($file)) {
        require $file;
    }
});

echo "=== 博客系统安装重置脚本 ===\n\n";

try {
    // 检查数据库连接
    $config = require __DIR__ . '/config/database.php';
    
    // 连接到数据库
    $dsn = "mysql:host={$config['host']};port={$config['port']};charset={$config['charset']}";
    $pdo = new PDO($dsn, $config['username'], $config['password'], $config['options']);
    
    echo "✓ 数据库连接成功\n";
    
    // 检查数据库是否存在
    $stmt = $pdo->query("SHOW DATABASES LIKE '{$config['database']}'");
    $dbExists = $stmt->fetch();
    
    if ($dbExists) {
        echo "✓ 数据库 '{$config['database']}' 存在\n";
        
        // 切换到目标数据库
        $pdo->exec("USE {$config['database']}");
        
        // 获取所有表
        $tables = $pdo->query("SHOW TABLES")->fetchAll(PDO::FETCH_COLUMN);
        
        if (count($tables) > 0) {
            echo "\n正在清空数据库表...\n";
            
            // 禁用外键约束
            $pdo->exec("SET FOREIGN_KEY_CHECKS = 0");
            
            // 清空所有表数据
            foreach ($tables as $table) {
                $pdo->exec("TRUNCATE TABLE `$table`");
                echo "✓ 已清空表: $table\n";
            }
            
            // 启用外键约束
            $pdo->exec("SET FOREIGN_KEY_CHECKS = 1");
            
            echo "\n✓ 所有表数据已清空\n";
        } else {
            echo "✓ 数据库为空，无需清空\n";
        }
    } else {
        echo "✓ 数据库 '{$config['database']}' 不存在，无需清理\n";
    }
    
    // 删除安装状态文件（如果有）
    $installFile = __DIR__ . '/.installed';
    if (file_exists($installFile)) {
        unlink($installFile);
        echo "✓ 已删除安装状态文件\n";
    }
    
    echo "\n=== 重置完成 ===\n";
    echo "系统已恢复到未安装状态\n";
    echo "下次访问博客时将进入安装向导\n";
    
} catch (Exception $e) {
    echo "❌ 错误: " . $e->getMessage() . "\n";
    echo "\n请检查数据库配置是否正确\n";
}

// 等待用户确认
echo "\n按 Enter 键继续...";
fgets(STDIN);