<!DOCTYPE html>
<html lang="zh-CN">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $title ?? '后台管理 - 轻量级博客系统' ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        .sidebar { min-height: 100vh; }
        .nav-link { color: #adb5bd; }
        .nav-link:hover, .nav-link.active { color: #fff; background-color: #495057; }
        .content { padding: 20px; }
        .stat-card { transition: transform 0.2s; }
        .stat-card:hover { transform: translateY(-2px); }
        .login-container { max-width: 400px; margin: 100px auto; }
    </style>
</head>
<body>
    <?php 
    // 检查登录状态
    $isLoggedIn = isset($_SESSION['logged_in']) && $_SESSION['logged_in'] === true;
    ?>
    
    <div class="d-flex">
        <!-- 侧边栏 - 仅在登录后显示 -->
        <?php if ($isLoggedIn): ?>
        <div class="bg-dark sidebar" style="width: 250px;">
            <div class="p-3">
                <a href="/admin.php?action=dashboard" class="d-flex align-items-center mb-3 mb-md-0 me-md-auto text-white text-decoration-none">
                    <i class="fas fa-cogs me-2"></i>
                    <span class="fs-4">后台管理</span>
                </a>
            </div>
            
            <ul class="nav nav-pills flex-column mb-auto">
                <li class="nav-item">
                    <a href="/admin.php?action=dashboard" class="nav-link <?= $activeMenu === 'dashboard' ? 'active' : '' ?>">
                        <i class="fas fa-tachometer-alt me-2"></i>仪表盘
                    </a>
                </li>
                <li>
                    <a href="/admin.php?action=posts" class="nav-link <?= $activeMenu === 'posts' ? 'active' : '' ?>">
                        <i class="fas fa-file-alt me-2"></i>文章管理
                    </a>
                </li>
                <li>
                    <a href="/admin.php?action=categories" class="nav-link <?= $activeMenu === 'categories' ? 'active' : '' ?>">
                        <i class="fas fa-folder me-2"></i>分类管理
                    </a>
                </li>
                <li>
                    <a href="/admin.php?action=comments" class="nav-link <?= $activeMenu === 'comments' ? 'active' : '' ?>">
                        <i class="fas fa-comments me-2"></i>评论管理
                        <?php if (isset($pendingComments) && $pendingComments > 0): ?>
                            <span class="badge bg-danger ms-2"><?= $pendingComments ?></span>
                        <?php endif; ?>
                    </a>
                </li>
                
                <!-- 系统管理菜单 -->
                <li class="nav-item mt-3">
                    <small class="text-muted ms-3">系统管理</small>
                </li>
                <li>
                    <a href="/admin.php?action=settings" class="nav-link <?= $activeMenu === 'settings' ? 'active' : '' ?>">
                        <i class="fas fa-cog me-2"></i>网站配置
                    </a>
                </li>
                <li>
                    <a href="/admin.php?action=navigation" class="nav-link <?= $activeMenu === 'navigation' ? 'active' : '' ?>">
                        <i class="fas fa-bars me-2"></i>导航菜单
                    </a>
                </li>
                <li>
                    <a href="/admin.php?action=links" class="nav-link <?= $activeMenu === 'links' ? 'active' : '' ?>">
                        <i class="fas fa-link me-2"></i>友情链接
                    </a>
                </li>
                <li>
                    <a href="/admin.php?action=admin-users" class="nav-link <?= $activeMenu === 'admin-users' ? 'active' : '' ?>">
                        <i class="fas fa-users me-2"></i>管理员管理
                    </a>
                </li>
                <li>
                    <a href="/admin.php?action=logs" class="nav-link <?= $activeMenu === 'logs' ? 'active' : '' ?>">
                        <i class="fas fa-history me-2"></i>系统日志
                    </a>
                </li>
            </ul>
            
            <div class="border-top pt-3 mt-3">
                <ul class="nav nav-pills flex-column">
                    <li>
                        <a href="/admin.php?action=change-password" class="nav-link <?= $activeMenu === 'change-password' ? 'active' : '' ?>">
                            <i class="fas fa-key me-2"></i>修改密码
                        </a>
                    </li>
                    <li>
                        <a href="/" class="nav-link" target="_blank">
                            <i class="fas fa-external-link-alt me-2"></i>访问网站
                        </a>
                    </li>
                    <li>
                        <a href="/admin.php?action=logout" class="nav-link text-danger">
                            <i class="fas fa-sign-out-alt me-2"></i>退出登录
                        </a>
                    </li>
                </ul>
            </div>
        </div>
        <?php endif; ?>

        <!-- 主要内容 -->
        <div class="flex-grow-1 <?= $isLoggedIn ? '' : 'w-100' ?>">
            <!-- 顶部导航 - 仅在登录后显示 -->
            <?php if ($isLoggedIn): ?>
            <nav class="navbar navbar-light bg-light border-bottom">
                <div class="container-fluid">
                    <span class="navbar-brand mb-0 h6">
                        <i class="fas fa-user me-2"></i>
                        欢迎, <?= $_SESSION['username'] ?? '管理员' ?>
                    </span>
                </div>
            </nav>
            <?php endif; ?>

            <!-- 消息提示 -->
            <?php if (isset($_SESSION['success'])): ?>
            <div class="alert alert-success alert-dismissible fade show m-3" role="alert">
                <?= $_SESSION['success'] ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
            <?php unset($_SESSION['success']); endif; ?>
            
            <?php if (isset($_SESSION['error'])): ?>
            <div class="alert alert-danger alert-dismissible fade show m-3" role="alert">
                <?= $_SESSION['error'] ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
            <?php unset($_SESSION['error']); endif; ?>

            <!-- 内容区域 -->
            <div class="content">
                <?= $content ?>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>