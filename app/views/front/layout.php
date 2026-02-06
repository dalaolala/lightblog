<!DOCTYPE html>
<html lang="zh-CN">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $title ?? '轻量级博客系统' ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        .navbar-brand { font-weight: bold; }
        .post-card { transition: transform 0.2s; }
        .post-card:hover { transform: translateY(-2px); }
        .post-content img { max-width: 100%; height: auto; }
        .comment-form { background: #f8f9fa; }
        .pagination .page-link { border-radius: 0.375rem; }
        
        /* 代码块样式 */
        .post-content pre {
            background-color: #f8f9fa;
            border: 1px solid #e9ecef;
            border-radius: 4px;
            padding: 16px;
            margin: 16px 0;
            overflow-x: auto;
            font-family: 'Courier New', monospace;
            font-size: 14px;
            line-height: 1.5;
            color: #333;
        }
        
        .post-content code {
            background-color: #f8f9fa;
            padding: 2px 4px;
            border-radius: 3px;
            font-family: 'Courier New', monospace;
            font-size: 13px;
            color: #d63384;
        }
        
        .post-content pre code {
            background: none;
            padding: 0;
            border-radius: 0;
            color: inherit;
            font-size: inherit;
        }
        
        /* 代码块语言标识样式 */
        .post-content pre[class*="language-"] {
            position: relative;
        }
        
        .post-content pre[class*="language-"]::before {
            content: attr(class);
            position: absolute;
            top: 0;
            right: 0;
            background: #6c757d;
            color: white;
            padding: 2px 8px;
            font-size: 12px;
            border-bottom-left-radius: 4px;
            text-transform: uppercase;
        }
    </style>
</head>
<body>
    <!-- 导航栏 -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-primary">
        <div class="container">
            <a class="navbar-brand" href="/">
                <i class="fas fa-blog me-2"></i>轻量博客
            </a>
            
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav me-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="/">首页</a>
                    </li>
                    <?php foreach ($categories ?? [] as $category): ?>
                    <li class="nav-item">
                        <a class="nav-link" href="/category/<?= $category['id'] ?>">
                            <?= htmlspecialchars($category['name']) ?>
                        </a>
                    </li>
                    <?php endforeach; ?>
                </ul>
                
                <div class="navbar-nav">
                    <a class="nav-link" href="/admin.php">
                        <i class="fas fa-sign-in-alt me-1"></i>后台管理
                    </a>
                </div>
            </div>
        </div>
    </nav>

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

    <!-- 主要内容 -->
    <main class="container mt-4">
        <?= $content ?>
    </main>

    <!-- 页脚 -->
    <footer class="bg-light mt-5 py-4">
        <div class="container text-center">
            <p class="mb-0"><?= htmlspecialchars($settings['site_copyright'] ?? '© ' . date('Y') . ' 轻量级博客系统') ?></p>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>