<?php

require_once '../app/Core/Database.php';
require_once '../app/models/Post.php';

use App\Models\Post;

header('Content-Type: text/plain; charset=utf-8');

try {
    $postModel = new Post();
    
    // 获取第25篇文章
    $post = $postModel->getPostById(25);
    
    if ($post) {
        echo "当前文章状态：\n";
        echo "文章ID: " . $post['id'] . "\n";
        echo "标题: " . $post['title'] . "\n";
        echo "内容类型: " . ($post['content_type'] ?? '未设置') . "\n";
        echo "内容预览: " . substr($post['content'], 0, 100) . "...\n";
        echo "HTML内容预览: " . substr($post['content_html'] ?? '', 0, 100) . "...\n";
        
        // 强制更新文章，触发重新渲染
        $updateData = [
            'title' => $post['title'],
            'slug' => $post['slug'],
            'content' => $post['content'],  // 保持内容不变
            'content_type' => 'markdown',   // 确保是markdown
            'excerpt' => $post['excerpt'] ?? '',
            'category_id' => $post['category_id'] ?? null,
            'status' => $post['status']
        ];
        
        if ($postModel->update(25, $updateData)) {
            echo "\n重新生成内容成功！\n";
            
            // 重新获取文章验证
            $updatedPost = $postModel->getPostById(25);
            echo "更新后HTML内容预览: " . substr($updatedPost['content_html'] ?? '', 0, 300) . "\n";
        } else {
            echo "\n更新失败！\n";
        }
    } else {
        echo "文章不存在\n";
    }
} catch (Exception $e) {
    echo "错误: " . $e->getMessage() . "\n";
}

?>