<?php

namespace App\Controllers;

use App\Core\Installer;
use App\Core\Router;

/**
 * 安装控制器
 */
class InstallController
{
    /**
     * 显示安装向导
     */
    public function index(): void
    {
        $step = $_GET['step'] ?? 'welcome';
        $steps = Installer::getInstallSteps();
        
        if (!isset($steps[$step])) {
            $step = 'welcome';
        }

        // 检查是否已完成安装
        if (!$this->needsInstallation() && $step !== 'complete') {
            header('Location: /');
            exit;
        }

        // 根据步骤调用相应方法
        $method = 'step' . ucfirst($step);
        if (method_exists($this, $method)) {
            $this->$method();
        } else {
            $this->stepWelcome();
        }
    }

    /**
     * 欢迎页面
     */
    private function stepWelcome(): void
    {
        $this->renderView('install/welcome', [
            'currentStep' => 'welcome',
            'nextStep' => 'database'
        ]);
    }

    /**
     * 数据库配置页面
     */
    private function stepDatabase(): void
    {
        $config = require __DIR__ . '/../../config/database.php';
        
        // 从会话中恢复之前填写的配置
        if (isset($_SESSION['install_config'])) {
            $sessionConfig = $_SESSION['install_config'];
            $config['host'] = $sessionConfig['db_host'] ?? $config['host'];
            $config['port'] = $sessionConfig['db_port'] ?? $config['port'];
            $config['database'] = $sessionConfig['db_name'] ?? $config['database'];
            $config['username'] = $sessionConfig['db_user'] ?? $config['username'];
            $config['password'] = $sessionConfig['db_pass'] ?? $config['password'];
        }
        
        $this->renderView('install/database', [
            'currentStep' => 'database',
            'prevStep' => 'welcome',
            'nextStep' => 'admin',
            'config' => $config
        ]);
    }

    /**
     * 管理员设置页面
     */
    private function stepAdmin(): void
    {
        $this->renderView('install/admin', [
            'currentStep' => 'admin',
            'prevStep' => 'database',
            'nextStep' => 'site'
        ]);
    }

    /**
     * 网站配置页面
     */
    private function stepSite(): void
    {
        $this->renderView('install/site', [
            'currentStep' => 'site',
            'prevStep' => 'admin',
            'nextStep' => 'complete'
        ]);
    }

    /**
     * 安装完成页面
     */
    private function stepComplete(): void
    {
        $this->renderView('install/complete', [
            'currentStep' => 'complete'
        ]);
    }

    /**
     * 处理安装请求
     */
    public function process(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            echo json_encode(['success' => false, 'message' => '方法不允许']);
            return;
        }

        $action = $_POST['action'] ?? '';
        
        switch ($action) {
            case 'test_database':
                $this->testDatabase();
                break;
            case 'install':
                $this->doInstall();
                break;
            default:
                http_response_code(400);
                echo json_encode(['success' => false, 'message' => '无效的操作']);
        }
    }

    /**
     * 测试数据库连接
     */
    private function testDatabase(): void
    {
        $config = [
            'host' => $_POST['db_host'] ?? 'localhost',
            'port' => $_POST['db_port'] ?? '3306',
            'database' => $_POST['db_name'] ?? 'blog_system',
            'username' => $_POST['db_user'] ?? 'root',
            'password' => $_POST['db_pass'] ?? '',
            'charset' => 'utf8mb4',
            'options' => [
                \PDO::ATTR_ERRMODE => \PDO::ERRMODE_EXCEPTION,
                \PDO::ATTR_DEFAULT_FETCH_MODE => \PDO::FETCH_ASSOC,
                \PDO::ATTR_EMULATE_PREPARES => false,
            ]
        ];

        // 保存配置到会话
        $_SESSION['install_config'] = [
            'db_host' => $config['host'],
            'db_port' => $config['port'],
            'db_name' => $config['database'],
            'db_user' => $config['username'],
            'db_pass' => $config['password']
        ];

        $result = Installer::testDatabaseConnection($config);
        echo json_encode($result);
    }

    /**
     * 执行安装
     */
    private function doInstall(): void
    {
        $data = [
            'db_host' => $_POST['db_host'] ?? 'localhost',
            'db_port' => $_POST['db_port'] ?? '3306',
            'db_name' => $_POST['db_name'] ?? 'blog_system',
            'db_user' => $_POST['db_user'] ?? 'root',
            'db_pass' => $_POST['db_pass'] ?? '',
            'admin_username' => $_POST['admin_username'] ?? 'admin',
            'admin_email' => $_POST['admin_email'] ?? 'admin@blog.com',
            'admin_password' => $_POST['admin_password'] ?? 'admin123', // 使用默认密码
            'admin_display_name' => $_POST['admin_display_name'] ?? '系统管理员',
            'site_title' => $_POST['site_title'] ?? '我的个人博客',
            'site_domain' => $_POST['site_domain'] ?? 'http://blog.999.cc'
        ];

        $result = Installer::install($data);
        echo json_encode($result);
    }

    /**
     * 检查是否需要安装
     */
    private function needsInstallation(): bool
    {
        return Installer::needsInstallation();
    }

    /**
     * 渲染视图
     */
    private function renderView(string $view, array $data = []): void
    {
        extract($data);
        $viewFile = __DIR__ . '/../views/' . $view . '.php';
        
        if (file_exists($viewFile)) {
            require $viewFile;
        } else {
            throw new \Exception("视图文件不存在: {$viewFile}");
        }
    }
}