<?php
// 调试设置值脚本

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
use App\Models\SettingsModel;

try {
    // 连接数据库
    $db = Database::getInstance();
    $settingsModel = new SettingsModel();
    
    echo "=== 调试设置值 ===\n";
    
    // 检查数据库中的设置值
    $settings = $db->fetchAll("SELECT * FROM settings WHERE setting_key IN ('site_enabled', 'comments_enabled')");
    
    echo "数据库中的原始值：\n";
    foreach ($settings as $setting) {
        echo "- {$setting['setting_key']}: '{$setting['setting_value']}' (类型: {$setting['setting_type']})\n";
    }
    
    // 检查通过模型获取的值
    $allSettings = $settingsModel->getAll();
    
    echo "\n通过模型获取的值：\n";
    foreach (['site_enabled', 'comments_enabled'] as $key) {
        $value = $allSettings[$key] ?? '未设置';
        $type = gettype($value);
        echo "- {$key}: ";
        var_dump($value);
        echo " (类型: {$type})\n";
    }
    
    // 测试站点开关逻辑
    echo "\n=== 测试站点开关逻辑 ===\n";
    $siteEnabled = $allSettings['site_enabled'] ?? true;
    echo "site_enabled 值: ";
    var_dump($siteEnabled);
    
    if (isset($allSettings['site_enabled']) && !$allSettings['site_enabled']) {
        echo "✓ 站点应该显示维护页面\n";
    } else {
        echo "✓ 站点应该正常显示\n";
    }
    
} catch (Exception $e) {
    echo "错误: " . $e->getMessage() . "\n";
}
?>