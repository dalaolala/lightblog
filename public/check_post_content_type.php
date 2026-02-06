<?php

require_once '../app/Core/Database.php';
require_once '../app/models/Post.php';
require_once '../app/Core/MarkdownParser.php';

use App\Models\Post;
use App\Core\MarkdownParser;

header('Content-Type: text/plain; charset=utf-8');

try {
    $postModel = new Post();
    $post = $postModel->getPostById(25);
    
    if ($post) {
        echo "文章ID: " . $post['id'] . "\n";
        echo "标题: " . $post['title'] . "\n";
        echo "内容类型: " . ($post['content_type'] ?? '未设置') . "\n";
        echo "内容预览: " . substr($post['content'], 0, 200) . "\n";
        echo "HTML内容预览: " . substr($post['content_html'] ?? '', 0, 200) . "\n";
        
        // 测试Markdown解析
        echo "\n=== Markdown解析测试 ===\n";
        $testContent = "```\n测试代码块内容\n第二行\n```\n";
        echo "测试内容: " . $testContent . "\n";
        
        $parsed = MarkdownParser::parse($testContent);
        echo "解析结果: " . $parsed . "\n";
    } else {
        echo "文章不存在\n";
    }
} catch (Exception $e) {
    echo "错误: " . $e->getMessage() . "\n";
}

?>