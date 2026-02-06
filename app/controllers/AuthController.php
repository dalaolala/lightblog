<?php

namespace App\Controllers;

use App\Core\Controller;
use App\Core\Auth;
use App\Models\LogModel;

/**
 * 认证控制器
 */
class AuthController extends Controller
{
    private $auth;
    private $logModel;

    public function __construct()
    {
        parent::__construct();
        $this->auth = new Auth();
        $this->logModel = new LogModel();
    }

    /**
     * 登录页面
     */
    public function login(): void
    {
        // 如果已登录，重定向到仪表盘
        if ($this->auth->isLoggedIn()) {
            $this->redirect('/admin.php?action=dashboard');
            return;
        }
        
        $this->render('admin/login', [
            'csrfToken' => $this->generateCsrfToken()
        ]);
    }

    /**
     * 处理登录
     */
    public function authenticate(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect('/admin.php?action=login');
            return;
        }
        
        // 验证CSRF令牌
        if (!$this->validateCsrf()) {
            $_SESSION['error'] = '安全令牌验证失败';
            $this->redirect('/admin.php?action=login');
            return;
        }
        
        $username = trim($this->getPost('username', ''));
        $password = $this->getPost('password', '');
        
        if (empty($username) || empty($password)) {
            $_SESSION['error'] = '用户名和密码不能为空';
            $this->redirect('/admin.php?action=login');
            return;
        }
        
        if ($this->auth->login($username, $password)) {
            $_SESSION['success'] = '登录成功';
            // 记录登录日志
            $this->logModel->log($_SESSION['user_id'] ?? null, 'user_login', '用户登录: ' . $username);
            $this->redirect('/admin.php?action=dashboard');
        } else {
            $_SESSION['error'] = '用户名或密码错误';
            // 记录登录失败日志
            $this->logModel->log(null, 'login_failed', '登录失败 - 用户名: ' . $username);
            $this->redirect('/admin.php?action=login');
        }
    }

    /**
     * 注销
     */
    public function logout(): void
    {
        $this->auth->logout();
        $_SESSION['success'] = '已成功注销';
        $this->redirect('/admin.php?action=login');
    }
}