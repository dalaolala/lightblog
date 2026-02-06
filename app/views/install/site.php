<!DOCTYPE html>
<html lang="zh-CN">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>网站配置 - 博客系统安装向导</title>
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

            <!-- 网站配置表单 -->
            <h2 class="text-center mb-4">网站配置</h2>
            <p class="text-muted text-center mb-4">设置网站的基本信息，这些配置可以在后台管理中修改。</p>

            <form id="siteForm">
                <div class="mb-3">
                    <label for="site_title" class="form-label">网站标题</label>
                    <input type="text" class="form-control" id="site_title" name="site_title" 
                           value="我的个人博客" required>
                    <div class="form-text">显示在网站顶部的标题</div>
                </div>

                <div class="mb-3">
                    <label for="site_domain" class="form-label">网站域名</label>
                    <input type="url" class="form-control" id="site_domain" name="site_domain" 
                           value="http://blog.999.cc" required>
                    <div class="form-text">网站的完整域名，包括 http:// 或 https://</div>
                </div>

                <div class="mb-3">
                    <label for="site_slogan" class="form-label">网站标语</label>
                    <input type="text" class="form-control" id="site_slogan" name="site_slogan" 
                           value="分享技术与生活">
                    <div class="form-text">网站的副标题或标语</div>
                </div>

                <div class="mb-3">
                    <label for="site_keywords" class="form-label">SEO关键词</label>
                    <input type="text" class="form-control" id="site_keywords" name="site_keywords" 
                           value="博客,技术,生活,教程">
                    <div class="form-text">用逗号分隔的关键词，用于搜索引擎优化</div>
                </div>

                <div class="mb-3">
                    <label for="site_description" class="form-label">SEO描述</label>
                    <textarea class="form-control" id="site_description" name="site_description" rows="3">一个分享技术与生活感悟的个人博客</textarea>
                    <div class="form-text">网站的简要描述，用于搜索引擎优化</div>
                </div>

                <div class="alert alert-info">
                    <h6><i class="bi bi-gear"></i> 其他设置：</h6>
                    <ul class="mb-0">
                        <li>评论功能：默认启用</li>
                        <li>网站状态：默认启用</li>
                        <li>导航菜单：包含默认分类链接</li>
                        <li>友情链接：包含示例链接</li>
                    </ul>
                </div>

                <div class="d-flex justify-content-between mt-4">
                    <a href="?step=<?= $prevStep ?>" class="btn btn-outline-secondary">上一步</a>
                    <button type="button" class="btn btn-primary" id="installButton">开始安装</button>
                </div>
            </form>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        document.getElementById('installButton').addEventListener('click', function() {
            const button = this;
            const originalText = button.innerHTML;
            
            // 禁用按钮并显示加载状态
            button.disabled = true;
            button.innerHTML = '<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span> 正在安装...';
            
            // 收集所有步骤的数据
            const formData = new FormData(document.getElementById('siteForm'));
            
            // 添加数据库和管理员数据（这里需要从前面步骤获取）
            const dbHost = '<?= $_SESSION["install_config"]["db_host"] ?? "localhost" ?>';
            const dbPort = '<?= $_SESSION["install_config"]["db_port"] ?? "3306" ?>';
            const dbName = '<?= $_SESSION["install_config"]["db_name"] ?? "blog_system" ?>';
            const dbUser = '<?= $_SESSION["install_config"]["db_user"] ?? "root" ?>';
            const dbPass = '<?= $_SESSION["install_config"]["db_pass"] ?? "" ?>';
            const adminUser = '<?= $_SESSION["install_config"]["admin_username"] ?? "admin" ?>';
            const adminEmail = '<?= $_SESSION["install_config"]["admin_email"] ?? "admin@blog.com" ?>';
            const adminPass = '<?= $_SESSION["install_config"]["admin_password"] ?? "" ?>';
            const adminName = '<?= $_SESSION["install_config"]["admin_display_name"] ?? "系统管理员" ?>';
            
            formData.append('action', 'install');
            formData.append('db_host', dbHost);
            formData.append('db_port', dbPort);
            formData.append('db_name', dbName);
            formData.append('db_user', dbUser);
            formData.append('db_pass', dbPass);
            formData.append('admin_username', adminUser);
            formData.append('admin_email', adminEmail);
            formData.append('admin_password', adminPass);
            formData.append('admin_display_name', adminName);
            
            fetch('install.php?action=process', {
                method: 'POST',
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    // 安装成功，跳转到完成页面
                    window.location.href = '?step=complete';
                } else {
                    // 安装失败，显示错误信息
                    alert('安装失败: ' + data.message);
                    button.disabled = false;
                    button.innerHTML = originalText;
                }
            })
            .catch(error => {
                alert('网络错误: ' + error.message);
                button.disabled = false;
                button.innerHTML = originalText;
            });
        });
    </script>
</body>
</html>