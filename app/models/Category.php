<?php

namespace App\Models;

use App\Core\Database;

/**
 * 分类模型
 */
class Category
{
    private $db;

    public function __construct()
    {
        $this->db = Database::getInstance();
    }

    /**
     * 获取所有分类（包含文章数量）
     */
    public function getAll(): array
    {
        $sql = "SELECT c.*, COUNT(p.id) as post_count 
                FROM categories c 
                LEFT JOIN posts p ON c.id = p.category_id AND p.status = 'published' AND p.published_at <= NOW()
                GROUP BY c.id 
                ORDER BY c.name ASC";
        return $this->db->fetchAll($sql);
    }

    /**
     * 根据ID获取分类
     */
    public function getById(int $id): ?array
    {
        return $this->db->fetch("SELECT * FROM categories WHERE id = ?", [$id]);
    }

    /**
     * 根据slug获取分类
     */
    public function getBySlug(string $slug): ?array
    {
        return $this->db->fetch("SELECT * FROM categories WHERE slug = ?", [$slug]);
    }

    /**
     * 创建分类
     */
    public function create(array $data): bool
    {
        $sql = "INSERT INTO categories (name, slug, description) VALUES (?, ?, ?)";
        
        try {
            $this->db->execute($sql, [
                $data['name'],
                $data['slug'],
                $data['description'] ?? ''
            ]);
            return true;
        } catch (\Exception $e) {
            return false;
        }
    }

    /**
     * 更新分类
     */
    public function update(int $id, array $data): bool
    {
        $sql = "UPDATE categories SET name = ?, slug = ?, description = ?, updated_at = NOW() WHERE id = ?";
        
        try {
            $this->db->execute($sql, [
                $data['name'],
                $data['slug'],
                $data['description'] ?? '',
                $id
            ]);
            return true;
        } catch (\Exception $e) {
            return false;
        }
    }

    /**
     * 删除分类
     */
    public function delete(int $id): bool
    {
        try {
            $this->db->execute("DELETE FROM categories WHERE id = ?", [$id]);
            return true;
        } catch (\Exception $e) {
            return false;
        }
    }

    /**
     * 获取分类下的文章数量
     */
    public function getPostCount(int $categoryId): int
    {
        $sql = "SELECT COUNT(*) FROM posts WHERE category_id = ? AND status = 'published' AND published_at <= NOW()";
        return (int) $this->db->fetchColumn($sql, [$categoryId]);
    }

    /**
     * 生成slug
     */
    public function generateSlug(string $name): string
    {
        $slug = preg_replace('/[^\p{L}\p{N}\s]/u', '', $name);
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
        $result = $this->db->fetch("SELECT id FROM categories WHERE slug = ?", [$slug]);
        return $result !== null;
    }
}