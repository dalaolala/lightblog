<?php

namespace App\Models;

use App\Core\Database;

/**
 * 文章模型
 */
class Post
{
    private $db;

    public function __construct()
    {
        $this->db = Database::getInstance();
    }

    /**
     * 获取文章列表（支持分页）
     */
    public function getPosts(int $page = 1, int $perPage = 10, ?int $categoryId = null): array
    {
        $offset = ($page - 1) * $perPage;
        
        $where = "WHERE status = 'published' AND published_at <= NOW()";
        $params = [];
        
        if ($categoryId) {
            $where .= " AND category_id = ?";
            $params[] = $categoryId;
        }
        
        $sql = "SELECT p.*, c.name as category_name, u.display_name as author_name 
                FROM posts p 
                LEFT JOIN categories c ON p.category_id = c.id 
                LEFT JOIN users u ON p.author_id = u.id 
                {$where} 
                ORDER BY p.published_at DESC 
                LIMIT ? OFFSET ?";
        
        $params[] = $perPage;
        $params[] = $offset;
        
        $posts = $this->db->fetchAll($sql, $params);
        
        // 为每篇文章生成HTML内容摘要
        foreach ($posts as &$post) {
            $post['content_html'] = $this->renderContent($post['content'], $post['content_type'] ?? 'plain');
            // 生成摘要
            $post['excerpt_html'] = $this->generateExcerpt($post['content_html']);
        }
        
        return $posts;
    }

    /**
     * 获取文章总数
     */
    public function getTotalPosts(?int $categoryId = null): int
    {
        $where = "WHERE status = 'published' AND published_at <= NOW()";
        $params = [];
        
        if ($categoryId) {
            $where .= " AND category_id = ?";
            $params[] = $categoryId;
        }
        
        $sql = "SELECT COUNT(*) FROM posts {$where}";
        
        return (int) $this->db->fetchColumn($sql, $params);
    }

    /**
     * 根据ID获取文章
     */
    public function getPostById(int $id): ?array
    {
        $sql = "SELECT p.*, c.name as category_name, u.display_name as author_name 
                FROM posts p 
                LEFT JOIN categories c ON p.category_id = c.id 
                LEFT JOIN users u ON p.author_id = u.id 
                WHERE p.id = ? AND p.status = 'published' AND p.published_at <= NOW()";
        
        $post = $this->db->fetch($sql, [$id]);
        if ($post) {
            $post['content_html'] = $this->renderContent($post['content'], $post['content_type'] ?? 'plain');
        }
        return $post;
    }

    /**
     * 根据slug获取文章
     */
    public function getPostBySlug(string $slug): ?array
    {
        $sql = "SELECT p.*, c.name as category_name, u.display_name as author_name 
                FROM posts p 
                LEFT JOIN categories c ON p.category_id = c.id 
                LEFT JOIN users u ON p.author_id = u.id 
                WHERE p.slug = ? AND p.status = 'published' AND p.published_at <= NOW()";
        
        $post = $this->db->fetch($sql, [$slug]);
        if ($post) {
            $post['content_html'] = $this->renderContent($post['content'], $post['content_type'] ?? 'plain');
        }
        return $post;
    }

    /**
     * 创建文章
     */
    public function create(array $data): bool
    {
        $sql = "INSERT INTO posts (title, slug, content, content_type, excerpt, category_id, author_id, status, featured_image, published_at) 
                VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
        
        try {
            $this->db->execute($sql, [
                $data['title'],
                $data['slug'],
                $data['content'],
                $data['content_type'] ?? 'plain',
                $data['excerpt'] ?? '',
                $data['category_id'] ?? null,
                $data['author_id'],
                $data['status'] ?? 'draft',
                $data['featured_image'] ?? null,
                ($data['status'] ?? 'draft') === 'published' ? date('Y-m-d H:i:s') : null
            ]);
            return true;
        } catch (\Exception $e) {
            return false;
        }
    }

    /**
     * 更新文章
     */
    public function update(int $id, array $data): bool
    {
        $sql = "UPDATE posts SET title = ?, slug = ?, content = ?, content_type = ?, excerpt = ?, category_id = ?, status = ?, featured_image = ?, updated_at = NOW() 
                WHERE id = ?";
        
        try {
            $this->db->execute($sql, [
                $data['title'],
                $data['slug'],
                $data['content'],
                $data['content_type'] ?? 'plain',
                $data['excerpt'] ?? '',
                $data['category_id'] ?? null,
                $data['status'],
                $data['featured_image'] ?? null,
                $id
            ]);
            return true;
        } catch (\Exception $e) {
            return false;
        }
    }

    /**
     * 删除文章
     */
    public function delete(int $id): bool
    {
        try {
            $this->db->execute("DELETE FROM posts WHERE id = ?", [$id]);
            return true;
        } catch (\Exception $e) {
            return false;
        }
    }

    /**
     * 增加文章浏览量
     */
    public function incrementViewCount(int $id): void
    {
        $this->db->execute("UPDATE posts SET view_count = view_count + 1 WHERE id = ?", [$id]);
    }

    /**
     * 生成slug
     */
    public function generateSlug(string $title): string
    {
        $slug = preg_replace('/[^\p{L}\p{N}\s]/u', '', $title);
        $slug = preg_replace('/\s+/', '-', $slug);
        $slug = strtolower($slug);
        
        // 检查slug是否已存在
        $counter = 1;
        $originalSlug = $slug;
        
        while ($this->slugExists($slug)) {
            $slug = $originalSlug . '-' . $counter;
            $counter++;
        }
        
        return $slug;
    }

    /**
     * 检查slug是否已存在
     */
    private function slugExists(string $slug): bool
    {
        $result = $this->db->fetch("SELECT id FROM posts WHERE slug = ?", [$slug]);
        return $result !== null;
    }

    /**
     * 渲染文章内容
     */
    private function renderContent(string $content, string $contentType = 'plain'): string
    {
        if ($contentType === 'markdown') {
            // 直接包含MarkdownParser文件
            require_once __DIR__ . '/../Core/MarkdownParser.php';
            return \App\Core\MarkdownParser::safeParse($content);
        }
        
        // 默认处理普通文本
        return nl2br(htmlspecialchars($content));
    }

    /**
     * 生成文章摘要
     */
    private function generateExcerpt(string $htmlContent, int $maxLength = 150): string
    {
        // 移除HTML标签，但保留<pre>和<code>标签用于代码块显示
        $text = strip_tags($htmlContent, '<pre><code>');
        
        // 截取指定长度
        if (mb_strlen($text) > $maxLength) {
            $text = mb_substr($text, 0, $maxLength) . '...';
        }
        
        return $text;
    }
}