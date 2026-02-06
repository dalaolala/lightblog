<?php

namespace App\Models;

use App\Core\Database;

/**
 * 网站配置模型
 */
class SettingsModel
{
    private $db;

    public function __construct()
    {
        $this->db = Database::getInstance();
    }

    /**
     * 获取所有配置
     */
    public function getAll(): array
    {
        $settings = $this->db->fetchAll("SELECT * FROM settings ORDER BY setting_key ASC");
        $result = [];
        
        foreach ($settings as $setting) {
            $result[$setting['setting_key']] = $this->formatValue($setting['setting_value'], $setting['setting_type']);
        }
        
        return $result;
    }

    /**
     * 获取单个配置
     */
    public function get(string $key, $default = null)
    {
        $setting = $this->db->fetch("SELECT * FROM settings WHERE setting_key = ?", [$key]);
        
        if (!$setting) {
            return $default;
        }
        
        return $this->formatValue($setting['setting_value'], $setting['setting_type']);
    }

    /**
     * 设置配置
     * * 修复说明：这里确保方法最终一定返回 bool 类型
     */
    public function set(string $key, $value, string $type = 'string', string $description = ''): bool
    {
        $formattedValue = $this->formatForStorage($value, $type);
        
        $existing = $this->db->fetch("SELECT id FROM settings WHERE setting_key = ?", [$key]);
        
        // 注意：这里不要加 return，只执行操作
        if ($existing) {
            $sql = "UPDATE settings SET setting_value = ?, setting_type = ?, description = ?, updated_at = NOW() WHERE setting_key = ?";
            $this->db->execute($sql, [$formattedValue, $type, $description, $key]);
        } else {
            $sql = "INSERT INTO settings (setting_key, setting_value, setting_type, description) VALUES (?, ?, ?, ?)";
            $this->db->execute($sql, [$key, $formattedValue, $type, $description]);
        }
        
        // 强制返回布尔值 true，解决 TypeError
        return true;
    }

    /**
     * 删除配置
     */
    public function delete(string $key): bool
    {
        $this->db->execute("DELETE FROM settings WHERE setting_key = ?", [$key]);
        return true;
    }

    /**
     * 格式化存储值
     */
    private function formatForStorage($value, string $type): string
    {
        switch ($type) {
            case 'boolean':
                return $value ? '1' : '0';
            case 'integer':
                return (string) intval($value);
            case 'json':
                return json_encode($value, JSON_UNESCAPED_UNICODE);
            default:
                return (string) $value;
        }
    }

    /**
     * 格式化返回值
     */
    private function formatValue(string $value, string $type)
    {
        switch ($type) {
            case 'boolean':
                return $value === '1' || $value === 'true';
            case 'integer':
                return intval($value);
            case 'json':
                return json_decode($value, true) ?: $value;
            default:
                return $value;
        }
    }
}