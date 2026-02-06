<?php

namespace App\Models;

use App\Core\Database;

/**
 * 友情链接模型
 */
class LinkModel
{
    private $db;

    public function __construct()
    {
        $this->db = Database::getInstance();
    }

    /**
     * 获取所有友情链接（按排序）
     */
    public function getAll(): array
    {
        return $this->db->fetchAll("SELECT * FROM links WHERE is_active = 1 ORDER BY sort_order ASC, id ASC");
    }

    /**
     * 获取所有友情链接（包含禁用）
     */
    public function getAllWithInactive(): array
    {
        return $this->db->fetchAll("SELECT * FROM links ORDER BY sort_order ASC, id ASC");
    }

    /**
     * 根据ID获取友情链接
     */
    public function getById(int $id): ?array
    {
        return $this->db->fetch("SELECT * FROM links WHERE id = ?", [$id]);
    }

    /**
     * 创建友情链接
     */
    public function create(array $data): bool
    {
        $sql = "INSERT INTO links (name, url, description, logo, sort_order, is_active) VALUES (?, ?, ?, ?, ?, ?)";
        
        try {
            $this->db->execute($sql, [
                $data['name'],
                $data['url'],
                $data['description'] ?? '',
                $data['logo'] ?? '',
                $data['sort_order'] ?? 0,
                $data['is_active'] ?? true
            ]);
            return true;
        } catch (\Exception $e) {
            return false;
        }
    }

    /**
     * 更新友情链接
     */
    public function update(int $id, array $data): bool
    {
        $sql = "UPDATE links SET name = ?, url = ?, description = ?, logo = ?, sort_order = ?, is_active = ?, updated_at = NOW() WHERE id = ?";
        
        try {
            $this->db->execute($sql, [
                $data['name'],
                $data['url'],
                $data['description'] ?? '',
                $data['logo'] ?? '',
                $data['sort_order'] ?? 0,
                $data['is_active'] ?? true,
                $id
            ]);
            return true;
        } catch (\Exception $e) {
            return false;
        }
    }

    /**
     * 删除友情链接
     */
    public function delete(int $id): bool
    {
        try {
            $this->db->execute("DELETE FROM links WHERE id = ?", [$id]);
            return true;
        } catch (\Exception $e) {
            return false;
        }
    }
}