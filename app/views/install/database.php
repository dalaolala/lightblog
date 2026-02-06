<!DOCTYPE html>
<html lang="zh-CN">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>数据库配置 - 博客系统安装向导</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.7.2/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        body {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
        }
        .install-container {
            background: white;
            border-radius: 15px;
            box-shadow: 0 20px 40px rgba(0,0,0,0.1);
            max-width: 800px;
            width: 100%;
        }
        .step-indicator {
            display: flex;
            justify-content: space-between;
            margin-bottom: 30px;
            position: relative;
        }
        .step-indicator::before {
            content: '';
            position: absolute;
            top: 20px;
            left: 0;
            right: 0;
            height: 2px;
            background: #e9ecef;
            z-index: 1;
        }
        .step {
            text-align: center;
            position: relative;
            z-index: 2;
            flex: 1;
        }
        .step-number {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background: #e9ecef;
            color: #6c757d;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 10px;
            font-weight: bold;
        }
        .step.active .step-number {
            background: #007bff;
            color: white;
        }
        .step.completed .step-number {
            background: #28a745;
            color: white;
        }
        .step-title {
            font-size: 14px;
            color: #6c757d;
        }
        .step.active .step-title {
            color: #007bff;
            font-weight: bold;
        }
        .step.completed .step-title {
            color: #28a745;
            font-weight: bold;
        }
        .btn-primary {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border: none;
            padding: 10px 30px;
        }
        .connection-status {
            display: none;
            margin-top: 10px;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="install-container p-5">
            <!-- 步骤指示器 -->
            <div class="step-indicator">
                <?php
                $steps = [
                    'welcome' => '欢迎',
                    'database' => '数据库',
                    'admin' => '管理员',
                    'site' => '网站配置',
                    'complete' => '完成'
                ];
                $i = 1;
                foreach ($steps as $key => $title):
                    $isActive = $key === $currentStep;
                    $isCompleted = array_search($key, array_keys($steps)) < array_search($currentStep, array_keys($steps));
                ?>
                <div class="step <?= $isActive ? 'active' : ($isCompleted ? 'completed' : '') ?>">
                    <div class="step-number"><?= $i ?></div>
                    <div class="step-title"><?= $title ?></div>
                </div>
                <?php $i++; endforeach; ?>
            </div>

            <!-- 数据库配置表单 -->
            <h2 class="text-center mb-4">数据库配置</h2>
            <p class="text-muted text-center mb-4">请填写数据库连接信息，确保数据库已创建。</p>

            <form id="databaseForm">
                <div class="row">
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="db_host" class="form-label">数据库主机</label>
                            <input type="text" class="form-control" id="db_host" name="db_host" 
                                   value="<?= htmlspecialchars($config['host'] ?? 'localhost') ?>" required>
                            <div class="form-text">通常是 localhost 或 127.0.0.1</div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="db_port" class="form-label">端口号</label>
                            <input type="number" class="form-control" id="db_port" name="db_port" 
                                   value="<?= htmlspecialchars($config['port'] ?? '3306') ?>" required>
                            <div class="form-text">MySQL 默认端口是 3306</div>
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="db_name" class="form-label">数据库名</label>
                            <input type="text" class="form-control" id="db_name" name="db_name" 
                                   value="<?= htmlspecialchars($config['database'] ?? 'blog_system') ?>" required>
                            <div class="form-text">请确保数据库已创建</div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="db_user" class="form-label">用户名</label>
                            <input type="text" class="form-control" id="db_user" name="db_user" 
                                   value="<?= htmlspecialchars($config['username'] ?? 'root') ?>" required>
                        </div>
                    </div>
                </div>

                <div class="mb-4">
                    <label for="db_pass" class="form-label">密码</label>
                    <input type="password" class="form-control" id="db_pass" name="db_pass" 
                           value="<?= htmlspecialchars($config['password'] ?? '') ?>">
                    <div class="form-text">数据库用户密码</div>
                </div>

                <div class="connection-status" id="connectionStatus">
                    <!-- 连接状态信息将在这里显示 -->
                </div>

                <div class="d-flex justify-content-between mt-4">
                    <a href="?step=<?= $prevStep ?>" class="btn btn-outline-secondary">上一步</a>
                    <button type="button" class="btn btn-info" id="testConnection">测试连接</button>
                    <button type="button" class="btn btn-primary" id="nextStep">下一步</button>
                </div>
            </form>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        document.getElementById('testConnection').addEventListener('click', function() {
            const form = document.getElementById('databaseForm');
            const formData = new FormData(form);
            formData.append('action', 'test_database');

            const statusDiv = document.getElementById('connectionStatus');
            statusDiv.style.display = 'block';
            statusDiv.innerHTML = '<div class="alert alert-info"><i class="bi bi-hourglass-split"></i> 正在测试数据库连接...</div>';

            fetch('install.php?action=process', {
                method: 'POST',
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    statusDiv.innerHTML = '<div class="alert alert-success"><i class="bi bi-check-circle"></i> ' + data.message + '</div>';
                } else {
                    statusDiv.innerHTML = '<div class="alert alert-danger"><i class="bi bi-exclamation-circle"></i> ' + data.message + '</div>';
                }
            })
            .catch(error => {
                statusDiv.innerHTML = '<div class="alert alert-danger"><i class="bi bi-exclamation-circle"></i> 网络错误: ' + error.message + '</div>';
            });
        });

        document.getElementById('nextStep').addEventListener('click', function() {
            // 先测试连接，然后跳转
            const form = document.getElementById('databaseForm');
            const formData = new FormData(form);
            formData.append('action', 'test_database');

            const statusDiv = document.getElementById('connectionStatus');
            statusDiv.style.display = 'block';
            statusDiv.innerHTML = '<div class="alert alert-info"><i class="bi bi-hourglass-split"></i> 正在验证数据库连接...</div>';

            fetch('install.php?action=process', {
                method: 'POST',
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    statusDiv.innerHTML = '<div class="alert alert-success"><i class="bi bi-check-circle"></i> 连接成功，正在跳转...</div>';
                    setTimeout(() => {
                        window.location.href = '?step=<?= $nextStep ?>';
                    }, 1000);
                } else {
                    statusDiv.innerHTML = '<div class="alert alert-danger"><i class="bi bi-exclamation-circle"></i> ' + data.message + '</div>';
                }
            })
            .catch(error => {
                statusDiv.innerHTML = '<div class="alert alert-danger"><i class="bi bi-exclamation-circle"></i> 网络错误: ' + error.message + '</div>';
            });
        });
    </script>
</body>
</html>