<?php

namespace App\Models;

use App\Core\Database;

/**
 * 导航菜单模型
 */
class NavigationModel
{
    private $db;

    public function __construct()
    {
        $this->db = Database::getInstance();
    }

    /**
     * 获取所有导航菜单（按排序）
     */
    public function getAll(): array
    {
        return $this->db->fetchAll("SELECT * FROM navigation WHERE is_active = 1 ORDER BY sort_order ASC, id ASC");
    }

    /**
     * 获取所有导航菜单（包含禁用）
     */
    public function getAllWithInactive(): array
    {
        return $this->db->fetchAll("SELECT * FROM navigation ORDER BY sort_order ASC, id ASC");
    }

    /**
     * 根据ID获取导航菜单
     */
    public function getById(int $id): ?array
    {
        return $this->db->fetch("SELECT * FROM navigation WHERE id = ?", [$id]);
    }

    /**
     * 创建导航菜单
     */
    public function create(array $data): bool
    {
        $sql = "INSERT INTO navigation (title, url, sort_order, is_active) VALUES (?, ?, ?, ?)";
        
        try {
            $this->db->execute($sql, [
                $data['title'],
                $data['url'],
                $data['sort_order'] ?? 0,
                $data['is_active'] ?? true
            ]);
            return true;
        } catch (\Exception $e) {
            return false;
        }
    }

    /**
     * 更新导航菜单
     */
    public function update(int $id, array $data): bool
    {
        $sql = "UPDATE navigation SET title = ?, url = ?, sort_order = ?, is_active = ?, updated_at = NOW() WHERE id = ?";
        
        try {
            $this->db->execute($sql, [
                $data['title'],
                $data['url'],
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
     * 删除导航菜单
     */
    public function delete(int $id): bool
    {
        try {
            $this->db->execute("DELETE FROM navigation WHERE id = ?", [$id]);
            return true;
        } catch (\Exception $e) {
            return false;
        }
    }
}