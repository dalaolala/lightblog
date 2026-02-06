<?php

namespace App\Core;

/**
 * 数据库连接类
 * 使用PDO预处理语句，防止SQL注入
 */
class Database
{
    private static $instance = null;
    private $pdo;
    private $config;

    /**
     * 私有构造函数，单例模式
     */
    private function __construct()
    {
        $this->config = require __DIR__ . '/../../config/database.php';
        $this->connect();
    }

    /**
     * 获取数据库实例
     */
    public static function getInstance(): self
    {
        if (self::$instance === null) {
            self::$instance = new self();
        }
        return self::$instance;
    }

    /**
     * 清除数据库实例，用于重新加载配置
     */
    public static function clearInstance(): void
    {
        self::$instance = null;
    }

    /**
     * 建立数据库连接
     */
    private function connect(): void
    {
        try {
            $dsn = "mysql:host={$this->config['host']};port={$this->config['port']};dbname={$this->config['database']};charset={$this->config['charset']}";
            
            $this->pdo = new \PDO(
                $dsn,
                $this->config['username'],
                $this->config['password'],
                $this->config['options']
            );
        } catch (\PDOException $e) {
            throw new \RuntimeException("数据库连接失败: " . $e->getMessage());
        }
    }

    /**
     * 获取PDO实例
     */
    public function getPdo(): \PDO
    {
        return $this->pdo;
    }

    /**
     * 执行查询并返回所有结果
     */
    public function fetchAll(string $sql, array $params = []): array
    {
        $stmt = $this->execute($sql, $params);
        return $stmt->fetchAll();
    }

    /**
     * 执行查询并返回单行结果
     */
    public function fetch(string $sql, array $params = []): ?array
    {
        $stmt = $this->execute($sql, $params);
        $result = $stmt->fetch();
        return $result ?: null;
    }

    /**
     * 执行查询并返回单个值
     */
    public function fetchColumn(string $sql, array $params = [])
    {
        $stmt = $this->execute($sql, $params);
        return $stmt->fetchColumn();
    }

    /**
     * 执行INSERT/UPDATE/DELETE操作
     */
    public function execute(string $sql, array $params = []): \PDOStatement
    {
        $stmt = $this->pdo->prepare($sql);
        
        if (!$stmt->execute($params)) {
            throw new \RuntimeException("SQL执行失败: " . implode(', ', $stmt->errorInfo()));
        }
        
        return $stmt;
    }

    /**
     * 获取最后插入的ID
     */
    public function lastInsertId(): string
    {
        return $this->pdo->lastInsertId();
    }

    /**
     * 开始事务
     */
    public function beginTransaction(): bool
    {
        return $this->pdo->beginTransaction();
    }

    /**
     * 提交事务
     */
    public function commit(): bool
    {
        return $this->pdo->commit();
    }

    /**
     * 回滚事务
     */
    public function rollBack(): bool
    {
        return $this->pdo->rollBack();
    }
}