<!DOCTYPE html>
<html lang="zh-CN">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>管理员设置 - 博客系统安装向导</title>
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
        .password-strength {
            height: 5px;
            margin-top: 5px;
            border-radius: 2px;
            transition: all 0.3s;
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

            <!-- 管理员设置表单 -->
            <h2 class="text-center mb-4">管理员设置</h2>
            <p class="text-muted text-center mb-4">创建系统管理员账户，用于登录后台管理系统。</p>

            <form id="adminForm">
                <div class="row">
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="admin_username" class="form-label">用户名</label>
                            <input type="text" class="form-control" id="admin_username" name="admin_username" 
                                   value="admin" required>
                            <div class="form-text">用于登录系统的用户名</div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="admin_email" class="form-label">邮箱地址</label>
                            <input type="email" class="form-control" id="admin_email" name="admin_email" 
                                   value="admin@blog.com" required>
                            <div class="form-text">用于接收系统通知</div>
                        </div>
                    </div>
                </div>

                <div class="mb-3">
                    <label for="admin_display_name" class="form-label">显示名称</label>
                    <input type="text" class="form-control" id="admin_display_name" name="admin_display_name" 
                           value="系统管理员" required>
                    <div class="form-text">在系统中显示的名称</div>
                </div>

                <div class="alert alert-info">
                    <h6><i class="bi bi-info-circle"></i> 重要提示：</h6>
                    <ul class="mb-0">
                        <li>系统将使用默认密码 <strong>admin123</strong></li>
                        <li>安装完成后，请及时登录后台修改密码</li>
                        <li>管理员账户拥有系统最高权限，请妥善保管</li>
                    </ul>
                </div>

                <input type="hidden" id="admin_password" name="admin_password" value="admin123">
                <input type="hidden" id="confirm_password" name="confirm_password" value="admin123">

                <div class="d-flex justify-content-between mt-4">
                    <a href="?step=<?= $prevStep ?>" class="btn btn-outline-secondary">上一步</a>
                    <button type="button" class="btn btn-primary" id="nextStep">下一步</button>
                </div>
            </form>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        document.getElementById('nextStep').addEventListener('click', function() {
            const form = document.getElementById('adminForm');
            
            // 验证表单
            if (!form.checkValidity()) {
                form.reportValidity();
                return;
            }
            
            // 跳转到下一步
            window.location.href = '?step=<?= $nextStep ?>';
        });
    </script>
</body>
</html>