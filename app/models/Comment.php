<?php

namespace App\Models;

use App\Core\Database;

/**
 * 评论模型
 */
class Comment
{
    private $db;

    public function __construct()
    {
        $this->db = Database::getInstance();
    }

    /**
     * 获取文章的评论列表
     */
    public function getByPostId(int $postId, bool $approvedOnly = true): array
    {
        $where = "WHERE post_id = ?";
        $params = [$postId];
        
        if ($approvedOnly) {
            $where .= " AND is_approved = 1";
        }
        
        $sql = "SELECT * FROM comments {$where} ORDER BY created_at ASC";
        
        return $this->db->fetchAll($sql, $params);
    }

    /**
     * 获取待审核评论数量
     */
    public function getPendingCount(): int
    {
        return (int) $this->db->fetchColumn("SELECT COUNT(*) FROM comments WHERE is_approved = 0");
    }

    /**
     * 创建评论
     */
    public function create(array $data): bool
    {
        $sql = "INSERT INTO comments (post_id, author_name, author_email, content, ip_address, user_agent) 
                VALUES (?, ?, ?, ?, ?, ?)";
        
        try {
            $this->db->execute($sql, [
                $data['post_id'],
                $data['author_name'],
                $data['author_email'],
                $data['content'],
                $data['ip_address'] ?? $_SERVER['REMOTE_ADDR'] ?? '',
                $data['user_agent'] ?? $_SERVER['HTTP_USER_AGENT'] ?? ''
            ]);
            return true;
        } catch (\Exception $e) {
            return false;
        }
    }

    /**
     * 审核评论
     */
    public function approve(int $id): bool
    {
        try {
            $this->db->execute("UPDATE comments SET is_approved = 1 WHERE id = ?", [$id]);
            return true;
        } catch (\Exception $e) {
            return false;
        }
    }

    /**
     * 删除评论
     */
    public function delete(int $id): bool
    {
        try {
            $this->db->execute("DELETE FROM comments WHERE id = ?", [$id]);
            return true;
        } catch (\Exception $e) {
            return false;
        }
    }

    /**
     * 检查是否短时间内重复提交（防刷）
     */
    public function isSpam(string $ip, string $content, int $postId): bool
    {
        // 检查同一IP在5分钟内是否提交过相同内容的评论
        $sql = "SELECT COUNT(*) FROM comments 
                WHERE ip_address = ? AND content = ? AND post_id = ? 
                AND created_at > DATE_SUB(NOW(), INTERVAL 5 MINUTE)";
        
        $count = (int) $this->db->fetchColumn($sql, [$ip, $content, $postId]);
        
        return $count > 0;
    }

    /**
     * 验证评论内容
     */
    public function validate(array $data): array
    {
        $errors = [];
        
        if (empty(trim($data['author_name']))) {
            $errors[] = '请输入您的姓名';
        }
        
        if (empty(trim($data['author_email']))) {
            $errors[] = '请输入您的邮箱';
        } elseif (!filter_var($data['author_email'], FILTER_VALIDATE_EMAIL)) {
            $errors[] = '请输入有效的邮箱地址';
        }
        
        if (empty(trim($data['content']))) {
            $errors[] = '请输入评论内容';
        } elseif (strlen(trim($data['content'])) < 5) {
            $errors[] = '评论内容至少需要5个字符';
        }
        
        return $errors;
    }
}