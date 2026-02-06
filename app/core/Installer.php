<?php

namespace App\Core;

/**
 * 博客系统安装检测类
 */
class Installer
{
    /**
     * 检查系统是否需要安装
     */
    public static function needsInstallation(): bool
    {
        // 检查数据库配置文件是否存在
        $configFile = __DIR__ . '/../../config/database.php';
        if (!file_exists($configFile)) {
            return true;
        }

        // 检查数据库连接是否正常
        try {
            $db = Database::getInstance();
            
            // 检查必要的表是否存在
            $tables = $db->fetchAll("SHOW TABLES LIKE 'users'");
            if (empty($tables)) {
                return true;
            }
            
            // 检查是否有管理员用户
            $adminCount = $db->fetchColumn("SELECT COUNT(*) FROM users");
            if ($adminCount == 0) {
                return true;
            }
            
            return false;
        } catch (\Exception $e) {
            // 数据库连接失败，需要安装
            return true;
        }
    }

    /**
     * 获取安装步骤
     */
    public static function getInstallSteps(): array
    {
        return [
            'welcome' => [
                'title' => '欢迎安装博客系统',
                'description' => '欢迎使用轻量级博客系统，请按照提示完成安装。'
            ],
            'database' => [
                'title' => '数据库配置',
                'description' => '配置数据库连接信息，确保数据库已创建。'
            ],
            'admin' => [
                'title' => '管理员设置',
                'description' => '创建系统管理员账户。'
            ],
            'site' => [
                'title' => '网站配置',
                'description' => '设置网站基本信息。'
            ],
            'complete' => [
                'title' => '安装完成',
                'description' => '系统安装完成，可以开始使用了。'
            ]
        ];
    }

    /**
     * 测试数据库连接
     */
    public static function testDatabaseConnection(array $config): array
    {
        try {
            $dsn = "mysql:host={$config['host']};port={$config['port']};charset={$config['charset']}";
            
            if (!empty($config['database'])) {
                $dsn .= ";dbname={$config['database']}";
            }
            
            $pdo = new \PDO(
                $dsn,
                $config['username'],
                $config['password'],
                $config['options']
            );
            
            return ['success' => true, 'message' => '数据库连接成功'];
        } catch (\PDOException $e) {
            return ['success' => false, 'message' => '数据库连接失败: ' . $e->getMessage()];
        }
    }

    /**
     * 执行安装
     */
    public static function install(array $data): array
    {
        try {
            // 1. 保存数据库配置
            $configContent = "<?php\n\n/**\n * 数据库配置文件\n */\nreturn [\n";
            $configContent .= "    'host' => '" . addslashes($data['db_host']) . "',\n";
            $configContent .= "    'port' => '" . addslashes($data['db_port']) . "',\n";
            $configContent .= "    'database' => '" . addslashes($data['db_name']) . "',\n";
            $configContent .= "    'username' => '" . addslashes($data['db_user']) . "',\n";
            $configContent .= "    'password' => '" . addslashes($data['db_pass']) . "',\n";
            $configContent .= "    'charset' => 'utf8mb4',\n";
            $configContent .= "    'options' => [\n";
            $configContent .= "        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,\n";
            $configContent .= "        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,\n";
            $configContent .= "        PDO::ATTR_EMULATE_PREPARES => false,\n";
            $configContent .= "    ]\n";
            $configContent .= "];\n";

            file_put_contents(__DIR__ . '/../../config/database.php', $configContent);

            // 2. 重新初始化数据库连接
            Database::clearInstance();
            
            // 3. 删除并重新创建数据库表
            $db = Database::getInstance();
            
            // 检查表是否已存在，如果存在则删除
            $tables = $db->fetchAll("SHOW TABLES");
            $existingTables = [];
            foreach ($tables as $table) {
                $existingTables[] = $table[array_keys($table)[0]];
            }
            
            // 删除已存在的表（按正确的依赖顺序）
            $dropOrder = ['settings', 'links', 'navigation', 'comments', 'posts', 'categories', 'logs', 'users'];
            foreach ($dropOrder as $tableName) {
                if (in_array($tableName, $existingTables)) {
                    try {
                        $db->execute("DROP TABLE `$tableName`");
                    } catch (\Exception $e) {
                        // 忽略删除失败的错误，可能由于外键约束
                    }
                }
            }
            
            // 读取SQL文件并执行
            $sqlFile = __DIR__ . '/../../database.sql';
            if (file_exists($sqlFile)) {
                $sql = file_get_contents($sqlFile);
                
                // 分割SQL语句
                $statements = array_filter(array_map('trim', explode(';', $sql)));
                
                foreach ($statements as $statement) {
                    if (!empty($statement)) {
                        try {
                            $db->execute($statement);
                        } catch (\Exception $e) {
                            // 忽略一些常见的重复创建错误
                            if (strpos($e->getMessage(), 'already exists') === false && 
                                strpos($e->getMessage(), 'Duplicate key') === false) {
                                throw $e;
                            }
                        }
                    }
                }
            }

            // 3. 创建管理员用户（先删除默认用户，再创建新用户）
            // 检查是否已存在admin用户（数据库脚本已插入）
            $existingAdmin = $db->fetch("SELECT * FROM users WHERE username = ?", ['admin']);
            
            if (!$existingAdmin) {
                // 如果没有admin用户，创建新的管理员用户
                $passwordHash = password_hash($data['admin_password'] ?? 'admin123', PASSWORD_DEFAULT);
                $db->execute(
                    "INSERT INTO users (username, email, password_hash, display_name, role) VALUES (?, ?, ?, ?, 'admin')",
                    [$data['admin_username'] ?? 'admin', $data['admin_email'] ?? 'admin@blog.com', $passwordHash, $data['admin_display_name'] ?? '系统管理员']
                );
            } else {
                // 如果已存在admin用户，更新用户名和邮箱（如果需要）
                if ($data['admin_username'] !== 'admin') {
                    $db->execute("DELETE FROM users WHERE username = ?", [$data['admin_username']]);
                    $db->execute("UPDATE users SET username = ? WHERE username = 'admin'", [$data['admin_username']]);
                }
                
                if ($data['admin_email'] !== 'admin@blog.com') {
                    $db->execute("UPDATE users SET email = ? WHERE username = ?", [$data['admin_email'], $data['admin_username'] ?? 'admin']);
                }
            }

            // 4. 更新网站配置
            $settingsModel = new \App\Models\SettingsModel();
            $settingsModel->set('site_title', $data['site_title']);
            $settingsModel->set('site_domain', $data['site_domain']);

            return ['success' => true, 'message' => '系统安装成功！'];

        } catch (\Exception $e) {
            return ['success' => false, 'message' => '安装失败: ' . $e->getMessage()];
        }
    }
}