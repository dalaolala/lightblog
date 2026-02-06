<?php

namespace App\Controllers;

use App\Core\Controller;
use App\Models\SettingsModel;
use App\Models\NavigationModel;
use App\Models\LinkModel;
use App\Models\LogModel;
use App\Core\Auth;

/**
 * 系统管理控制器
 */
class SystemController extends Controller
{
    private $settingsModel;
    private $navigationModel;
    private $linkModel;
    private $logModel;
    private $auth;

    public function __construct()
    {
        parent::__construct();
        $this->settingsModel = new SettingsModel();
        $this->navigationModel = new NavigationModel();
        $this->linkModel = new LinkModel();
        $this->logModel = new LogModel();
        $this->auth = new Auth();
    }

    /**
     * 网站配置页面
     */
    public function settings(): void
    {
        $settings = $this->settingsModel->getAll();
        
        $this->render('admin/settings', [
            'settings' => $settings,
            'csrfToken' => $this->generateCsrfToken()
        ]);
    }

    /**
     * 保存网站配置
     */
    public function saveSettings(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect('/admin.php?action=settings');
            return;
        }

        // 验证CSRF令牌
        if (!$this->validateCsrf()) {
            $_SESSION['error'] = '安全令牌验证失败';
            $this->redirect('/admin.php?action=settings');
            return;
        }

        // 保存配置项
        $settings = [
            'site_title' => ['value' => $this->getPost('site_title'), 'type' => 'string'],
            'site_slogan' => ['value' => $this->getPost('site_slogan'), 'type' => 'string'],
            'site_domain' => ['value' => $this->getPost('site_domain'), 'type' => 'string'],
            'site_copyright' => ['value' => $this->getPost('site_copyright'), 'type' => 'string'],
            'site_keywords' => ['value' => $this->getPost('site_keywords'), 'type' => 'string'],
            'site_description' => ['value' => $this->getPost('site_description'), 'type' => 'string'],
            'site_enabled' => ['value' => $this->getPost('site_enabled', '0'), 'type' => 'boolean'],
            'comments_enabled' => ['value' => $this->getPost('comments_enabled', '0'), 'type' => 'boolean']
        ];

        foreach ($settings as $key => $config) {
            $this->settingsModel->set($key, $config['value'], $config['type']);
        }

        // 记录日志
        $userId = $_SESSION['user_id'] ?? null;
        $this->logModel->log($userId, 'update_settings', '更新网站配置');

        $_SESSION['success'] = '网站配置保存成功';
        $this->redirect('/admin.php?action=settings');
    }

    /**
     * 导航菜单管理页面
     */
    public function navigation(): void
    {
        $navigation = $this->navigationModel->getAllWithInactive();
        
        $this->render('admin/navigation', [
            'navigation' => $navigation,
            'csrfToken' => $this->generateCsrfToken()
        ]);
    }

    /**
     * 保存导航菜单
     */
    public function saveNavigation(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect('/admin.php?action=navigation');
            return;
        }

        // 验证CSRF令牌
        if (!$this->validateCsrf()) {
            $_SESSION['error'] = '安全令牌验证失败';
            $this->redirect('/admin.php?action=navigation');
            return;
        }

        $id = $this->getPost('id');
        $data = [
            'title' => $this->getPost('title'),
            'url' => $this->getPost('url'),
            'sort_order' => (int) $this->getPost('sort_order', 0),
            'is_active' => $this->getPost('is_active', '0') === '1'
        ];

        if ($id) {
            // 更新
            $result = $this->navigationModel->update((int) $id, $data);
            $action = 'update_navigation';
            $message = '导航菜单更新成功';
        } else {
            // 新建
            $result = $this->navigationModel->create($data);
            $action = 'create_navigation';
            $message = '导航菜单创建成功';
        }

        if ($result) {
            // 记录日志
            $userId = $_SESSION['user_id'] ?? null;
            $this->logModel->log($userId, $action, "导航菜单: {$data['title']}");

            $_SESSION['success'] = $message;
        } else {
            $_SESSION['error'] = '操作失败';
        }

        $this->redirect('/admin.php?action=navigation');
    }

    /**
     * 删除导航菜单
     */
    public function deleteNavigation(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect('/admin.php?action=navigation');
            return;
        }

        // 验证CSRF令牌
        if (!$this->validateCsrf()) {
            $_SESSION['error'] = '安全令牌验证失败';
            $this->redirect('/admin.php?action=navigation');
            return;
        }

        $id = (int) $this->getPost('id');
        
        if ($this->navigationModel->delete($id)) {
            // 记录日志
            $userId = $_SESSION['user_id'] ?? null;
            $this->logModel->log($userId, 'delete_navigation', "删除导航菜单 ID: {$id}");

            $_SESSION['success'] = '导航菜单删除成功';
        } else {
            $_SESSION['error'] = '删除失败';
        }

        $this->redirect('/admin.php?action=navigation');
    }

    /**
     * 友情链接管理页面
     */
    public function links(): void
    {
        $links = $this->linkModel->getAllWithInactive();
        
        $this->render('admin/links', [
            'links' => $links,
            'csrfToken' => $this->generateCsrfToken()
        ]);
    }

    /**
     * 保存友情链接
     */
    public function saveLink(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect('/admin.php?action=links');
            return;
        }

        // 验证CSRF令牌
        if (!$this->validateCsrf()) {
            $_SESSION['error'] = '安全令牌验证失败';
            $this->redirect('/admin.php?action=links');
            return;
        }

        $id = $this->getPost('id');
        $data = [
            'name' => $this->getPost('name'),
            'url' => $this->getPost('url'),
            'description' => $this->getPost('description'),
            'logo' => $this->getPost('logo'),
            'sort_order' => (int) $this->getPost('sort_order', 0),
            'is_active' => $this->getPost('is_active', '0') === '1'
        ];

        if ($id) {
            // 更新
            $result = $this->linkModel->update((int) $id, $data);
            $action = 'update_link';
            $message = '友情链接更新成功';
        } else {
            // 新建
            $result = $this->linkModel->create($data);
            $action = 'create_link';
            $message = '友情链接创建成功';
        }

        if ($result) {
            // 记录日志
            $userId = $_SESSION['user_id'] ?? null;
            $this->logModel->log($userId, $action, "友情链接: {$data['name']}");

            $_SESSION['success'] = $message;
        } else {
            $_SESSION['error'] = '操作失败';
        }

        $this->redirect('/admin.php?action=links');
    }

    /**
     * 删除友情链接
     */
    public function deleteLink(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect('/admin.php?action=links');
            return;
        }

        // 验证CSRF令牌
        if (!$this->validateCsrf()) {
            $_SESSION['error'] = '安全令牌验证失败';
            $this->redirect('/admin.php?action=links');
            return;
        }

        $id = (int) $this->getPost('id');
        
        if ($this->linkModel->delete($id)) {
            // 记录日志
            $userId = $_SESSION['user_id'] ?? null;
            $this->logModel->log($userId, 'delete_link', "删除友情链接 ID: {$id}");

            $_SESSION['success'] = '友情链接删除成功';
        } else {
            $_SESSION['error'] = '删除失败';
        }

        $this->redirect('/admin.php?action=links');
    }

    /**
     * 系统日志页面
     */
    public function logs(): void
    {
        $page = max(1, (int) ($this->getQuery('page') ?? 1));
        $perPage = 50;
        $offset = ($page - 1) * $perPage;

        $logs = $this->logModel->getLogs($perPage, $offset);
        $totalLogs = $this->logModel->getCount();
        $totalPages = ceil($totalLogs / $perPage);
        
        $this->render('admin/logs', [
            'logs' => $logs,
            'currentPage' => $page,
            'totalPages' => $totalPages,
            'totalLogs' => $totalLogs,
            'csrfToken' => $this->generateCsrfToken()
        ]);
    }

    /**
     * 清理日志
     */
    public function cleanupLogs(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect('/admin.php?action=logs');
            return;
        }

        // 验证CSRF令牌
        if (!$this->validateCsrf()) {
            $_SESSION['error'] = '安全令牌验证失败';
            $this->redirect('/admin.php?action=logs');
            return;
        }

        $days = (int) $this->getPost('days', 90);
        $cleaned = $this->logModel->cleanup($days);

        // 记录日志
        $userId = $_SESSION['user_id'] ?? null;
        $this->logModel->log($userId, 'cleanup_logs', "清理 {$days} 天前的日志，共清理 {$cleaned} 条");

        $_SESSION['success'] = "成功清理 {$cleaned} 条旧日志";
        $this->redirect('/admin.php?action=logs');
    }

    /**
     * 管理员管理页面（待完善）
     */
    public function adminUsers(): void
    {
        // 获取所有管理员
        $users = $this->db->fetchAll("SELECT * FROM users ORDER BY created_at DESC");
        
        $this->render('admin/admin-users', [
            'users' => $users,
            'csrfToken' => $this->generateCsrfToken()
        ]);
    }
}