<?php
/**
 * 系统初始化脚本
 * 用于初始化系统配置数据
 */

// 设置错误报告
ini_set('display_errors', 1);
error_reporting(E_ALL);

// 设置时区
date_default_timezone_set('Asia/Shanghai');

// 自动加载类
spl_autoload_register(function ($className) {
    $className = str_replace('App\\', '', $className);
    $file = __DIR__ . '/app/' . str_replace('\\', '/', $className) . '.php';
    
    if (file_exists($file)) {
        require $file;
    }
});

// 启动Session
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// 初始化数据库
use App\Core\Database;
use App\Models\SettingsModel;
use App\Models\NavigationModel;
use App\Models\LinkModel;

try {
    $db = Database::getInstance();
    $settingsModel = new SettingsModel();
    $navigationModel = new NavigationModel();
    $linkModel = new LinkModel();
    
    echo "开始初始化系统配置...\n";
    
    // 检查是否已存在配置
    $existingSettings = $settingsModel->getAll();
    if (!empty($existingSettings)) {
        echo "系统配置已存在，跳过初始化...\n";
        exit;
    }
    
    // 插入默认网站配置
    $defaultSettings = [
        'site_title' => ['value' => '我的个人博客', 'type' => 'string', 'desc' => '网站标题'],
        'site_slogan' => ['value' => '分享技术与生活', 'type' => 'string', 'desc' => '网站副标题/标语'],
        'site_domain' => ['value' => 'http://blog.999.cc', 'type' => 'string', 'desc' => '网站域名'],
        'site_copyright' => ['value' => '© 2025 我的博客. 保留所有权利.', 'type' => 'string', 'desc' => '版权信息'],
        'site_keywords' => ['value' => '博客,技术,生活,教程', 'type' => 'string', 'desc' => 'SEO关键词'],
        'site_description' => ['value' => '一个分享技术与生活感悟的个人博客', 'type' => 'string', 'desc' => 'SEO描述'],
        'site_enabled' => ['value' => true, 'type' => 'boolean', 'desc' => '站点开关'],
        'comments_enabled' => ['value' => true, 'type' => 'boolean', 'desc' => '评论开关']
    ];
    
    foreach ($defaultSettings as $key => $config) {
        $settingsModel->set($key, $config['value'], $config['type'], $config['desc']);
        echo "设置配置: {$key} = {$config['value']}\n";
    }
    
    // 插入默认导航菜单
    $defaultNav = [
        ['title' => '首页', 'url' => '/', 'sort' => 0],
        ['title' => '技术教程', 'url' => '/category/1', 'sort' => 1],
        ['title' => '生活随笔', 'url' => '/category/2', 'sort' => 2],
        ['title' => '新闻资讯', 'url' => '/category/3', 'sort' => 3]
    ];
    
    foreach ($defaultNav as $nav) {
        $navigationModel->create([
            'title' => $nav['title'],
            'url' => $nav['url'],
            'sort_order' => $nav['sort']
        ]);
        echo "创建导航菜单: {$nav['title']}\n";
    }
    
    // 插入示例友情链接
    $defaultLinks = [
        ['name' => '百度', 'url' => 'https://www.baidu.com', 'desc' => '全球最大的中文搜索引擎', 'sort' => 1],
        ['name' => '腾讯', 'url' => 'https://www.qq.com', 'desc' => '中国领先的互联网综合服务提供商', 'sort' => 2],
        ['name' => '阿里云', 'url' => 'https://www.aliyun.com', 'desc' => '全球领先的云计算服务商', 'sort' => 3]
    ];
    
    foreach ($defaultLinks as $link) {
        $linkModel->create([
            'name' => $link['name'],
            'url' => $link['url'],
            'description' => $link['desc'],
            'sort_order' => $link['sort']
        ]);
        echo "创建友情链接: {$link['name']}\n";
    }
    
    echo "系统初始化完成！\n";
    echo "请访问后台管理面板查看系统配置：/admin.php\n";
    
} catch (Exception $e) {
    echo "初始化失败: " . $e->getMessage() . "\n";
    if (ini_get('display_errors')) {
        echo "错误详情: " . $e->getTraceAsString() . "\n";
    }
}