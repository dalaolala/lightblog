<!DOCTYPE html>
<html lang="zh-CN">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>博客系统安装向导</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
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
        .step-title {
            font-size: 14px;
            color: #6c757d;
        }
        .step.active .step-title {
            color: #007bff;
            font-weight: bold;
        }
        .btn-primary {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border: none;
            padding: 10px 30px;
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
                <div class="step <?= $isActive ? 'active' : '' ?> <?= $isCompleted ? 'completed' : '' ?>">
                    <div class="step-number"><?= $i ?></div>
                    <div class="step-title"><?= $title ?></div>
                </div>
                <?php $i++; endforeach; ?>
            </div>

            <!-- 欢迎页面内容 -->
            <div class="text-center mb-4">
                <h1 class="display-4 text-primary mb-3">欢迎安装博客系统</h1>
                <p class="lead text-muted">欢迎使用轻量级博客系统，这是一个功能完善、易于使用的个人博客平台。</p>
            </div>

            <div class="row">
                <div class="col-md-6 mb-4">
                    <div class="card h-100">
                        <div class="card-body text-center">
                            <i class="bi bi-speedometer2" style="font-size: 3rem; color: #007bff;"></i>
                            <h5 class="card-title mt-3">高性能</h5>
                            <p class="card-text">基于现代PHP框架，响应迅速，性能优异。</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-6 mb-4">
                    <div class="card h-100">
                        <div class="card-body text-center">
                            <i class="bi bi-shield-check" style="font-size: 3rem; color: #28a745;"></i>
                            <h5 class="card-title mt-3">安全可靠</h5>
                            <p class="card-text">采用安全编码规范，防止常见安全漏洞。</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-6 mb-4">
                    <div class="card h-100">
                        <div class="card-body text-center">
                            <i class="bi bi-palette" style="font-size: 3rem; color: #6f42c1;"></i>
                            <h5 class="card-title mt-3">美观界面</h5>
                            <p class="card-text">响应式设计，支持移动设备，用户体验优秀。</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-6 mb-4">
                    <div class="card h-100">
                        <div class="card-body text-center">
                            <i class="bi bi-gear" style="font-size: 3rem; color: #fd7e14;"></i>
                            <h5 class="card-title mt-3">易于管理</h5>
                            <p class="card-text">简洁的后台管理界面，操作简单直观。</p>
                        </div>
                    </div>
                </div>
            </div>

            <div class="alert alert-info">
                <h6>系统要求：</h6>
                <ul class="mb-0">
                    <li>PHP 7.4 或更高版本</li>
                    <li>MySQL 5.7 或更高版本</li>
                    <li>支持 PDO 扩展</li>
                    <li>支持 JSON 扩展</li>
                </ul>
            </div>

            <div class="text-center mt-4">
                <a href="?step=<?= $nextStep ?>" class="btn btn-primary btn-lg">开始安装</a>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>