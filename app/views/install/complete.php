<!DOCTYPE html>
<html lang="zh-CN">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>安装完成 - 博客系统安装向导</title>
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
        .success-icon {
            font-size: 4rem;
            color: #28a745;
            margin-bottom: 20px;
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
                    $isCompleted = array_search($key, array_keys($steps)) <= array_search($currentStep, array_keys($steps));
                ?>
                <div class="step <?= $isActive ? 'active' : ($isCompleted ? 'completed' : '') ?>">
                    <div class="step-number"><?= $i ?></div>
                    <div class="step-title"><?= $title ?></div>
                </div>
                <?php $i++; endforeach; ?>
            </div>

            <!-- 安装完成内容 -->
            <div class="text-center">
                <div class="success-icon">
                    <i class="bi bi-check-circle-fill"></i>
                </div>
                
                <h1 class="display-4 text-success mb-3">安装完成！</h1>
                <p class="lead text-muted mb-4">恭喜！您的博客系统已成功安装。</p>

                <div class="row text-start mb-4">
                    <div class="col-md-6">
                        <div class="card mb-3">
                            <div class="card-body">
                                <h5 class="card-title"><i class="bi bi-house"></i> 访问网站</h5>
                                <p class="card-text">点击下方按钮访问您的博客首页。</p>
                                <a href="/" class="btn btn-outline-primary" target="_blank">查看网站</a>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="card mb-3">
                            <div class="card-body">
                                <h5 class="card-title"><i class="bi bi-gear"></i> 后台管理</h5>
                                <p class="card-text">登录后台管理系统进行内容管理。</p>
                                <a href="/admin.php" class="btn btn-outline-success" target="_blank">管理后台</a>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="alert alert-warning">
                    <h6><i class="bi bi-exclamation-triangle"></i> 重要提醒：</h6>
                    <ul class="mb-0">
                        <li>请妥善保管管理员账户信息</li>
                        <li>建议删除安装文件以增强安全性</li>
                        <li>定期备份数据库和文件</li>
                        <li>及时更新系统以获取安全修复</li>
                    </ul>
                </div>

                <div class="mt-4">
                    <a href="/" class="btn btn-primary btn-lg me-3">进入首页</a>
                    <a href="/admin.php" class="btn btn-success btn-lg">进入后台</a>
                </div>

                <div class="mt-4 text-muted">
                    <small>感谢您选择我们的博客系统！如有问题，请查阅文档或联系技术支持。</small>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>