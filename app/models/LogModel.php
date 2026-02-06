<?php

namespace App\Models;

use App\Core\Database;

/**
 * 系统日志模型
 */
class LogModel
{
    private $db;

    public function __construct()
    {
        $this->db = Database::getInstance();
    }

    /**
     * 记录日志
     */
    public function log(int $userId = null, string $action, string $description = '', string $ipAddress = null, string $userAgent = null): bool
    {
        $sql = "INSERT INTO system_logs (user_id, action, description, ip_address, user_agent) VALUES (?, ?, ?, ?, ?)";
        
        try {
            $this->db->execute($sql, [
                $userId,
                $action,
                $description,
                $ipAddress ?? ($_SERVER['REMOTE_ADDR'] ?? ''),
                $userAgent ?? ($_SERVER['HTTP_USER_AGENT'] ?? '')
            ]);
            return true;
        } catch (\Exception $e) {
            return false;
        }
    }

    /**
     * 获取日志列表
     */
    public function getLogs(int $limit = 100, int $offset = 0): array
    {
        $sql = "SELECT l.*, u.username, u.display_name 
                FROM system_logs l 
                LEFT JOIN users u ON l.user_id = u.id 
                ORDER BY l.created_at DESC 
                LIMIT ? OFFSET ?";
        
        return $this->db->fetchAll($sql, [$limit, $offset]);
    }

    /**
     * 获取日志数量
     */
    public function getCount(): int
    {
        return (int) $this->db->fetchColumn("SELECT COUNT(*) FROM system_logs");
    }

    /**
     * 清理旧日志
     */
    public function cleanup(int $days = 90): int
    {
        $sql = "DELETE FROM system_logs WHERE created_at < DATE_SUB(NOW(), INTERVAL ? DAY)";
        $stmt = $this->db->execute($sql, [$days]);
        return $stmt->rowCount();
    }
}