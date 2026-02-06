<?php

namespace App\Core;

/**
 * 用户认证类
 */
class Auth
{
    private $db;

    public function __construct()
    {
        $this->db = Database::getInstance();
        $this->startSession();
    }

    /**
     * 启动Session
     */
    private function startSession(): void
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
    }

    /**
     * 用户登录
     */
    public function login(string $username, string $password): bool
    {
        $user = $this->db->fetch(
            "SELECT * FROM users WHERE username = ? AND is_active = 1",
            [$username]
        );

        if ($user && password_verify($password, $user['password_hash'])) {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['username'] = $user['username'];
            $_SESSION['role'] = $user['role'];
            $_SESSION['logged_in'] = true;
            
            return true;
        }

        return false;
    }

    /**
     * 用户注销
     */
    public function logout(): void
    {
        $_SESSION = [];
        
        if (ini_get("session.use_cookies")) {
            $params = session_get_cookie_params();
            setcookie(session_name(), '', time() - 42000,
                $params["path"], $params["domain"],
                $params["secure"], $params["httponly"]
            );
        }
        
        session_destroy();
    }

    /**
     * 检查用户是否已登录
     */
    public function isLoggedIn(): bool
    {
        return isset($_SESSION['logged_in']) && $_SESSION['logged_in'] === true;
    }

    /**
     * 检查用户是否为管理员
     */
    public function isAdmin(): bool
    {
        return $this->isLoggedIn() && ($_SESSION['role'] ?? '') === 'admin';
    }

    /**
     * 获取当前用户信息
     */
    public function getUser(): ?array
    {
        if (!$this->isLoggedIn()) {
            return null;
        }

        return $this->db->fetch(
            "SELECT id, username, email, display_name, role FROM users WHERE id = ?",
            [$_SESSION['user_id']]
        );
    }

    /**
     * 要求登录验证
     */
    public function requireLogin(): void
    {
        if (!$this->isLoggedIn()) {
            header('Location: /admin.php?action=login');
            exit;
        }
    }

    /**
     * 要求管理员权限
     */
    public function requireAdmin(): void
    {
        $this->requireLogin();
        
        if (!$this->isAdmin()) {
            http_response_code(403);
            echo "403 - 权限不足";
            exit;
        }
    }

    /**
     * 创建密码哈希
     */
    public function hashPassword(string $password): string
    {
        return password_hash($password, PASSWORD_DEFAULT);
    }

    /**
     * 验证密码强度
     */
    public function validatePassword(string $password): bool
    {
        return strlen($password) >= 6;
    }

    /**
     * 更新用户密码
     */
    public function updatePassword(int $userId, string $currentPassword, string $newPassword): bool
    {
        // 获取当前用户信息
        $user = $this->db->fetch(
            "SELECT * FROM users WHERE id = ? AND is_active = 1",
            [$userId]
        );

        if (!$user) {
            return false;
        }

        // 验证当前密码
        if (!password_verify($currentPassword, $user['password_hash'])) {
            return false;
        }

        // 验证新密码强度
        if (!$this->validatePassword($newPassword)) {
            return false;
        }

        // 更新密码
        $newPasswordHash = $this->hashPassword($newPassword);
        
        $result = $this->db->execute(
            "UPDATE users SET password_hash = ?, updated_at = CURRENT_TIMESTAMP WHERE id = ?",
            [$newPasswordHash, $userId]
        );

        return $result !== false;
    }
}