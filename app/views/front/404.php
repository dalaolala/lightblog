<?php
ob_start();
?>

<!-- 404错误页面 -->
<div class="row justify-content-center">
    <div class="col-md-8 text-center">
        <div class="py-5">
            <i class="fas fa-exclamation-triangle fa-5x text-warning mb-4"></i>
            <h1 class="display-4 text-muted">404</h1>
            <h2 class="h3 mb-3">页面未找到</h2>
            <p class="lead text-muted mb-4">
                抱歉，您访问的页面不存在或已被删除。
            </p>
            <div class="d-flex justify-content-center gap-3">
                <a href="/" class="btn btn-primary">
                    <i class="fas fa-home me-1"></i>返回首页
                </a>
                <a href="javascript:history.back()" class="btn btn-outline-secondary">
                    <i class="fas fa-arrow-left me-1"></i>返回上一页
                </a>
            </div>
        </div>
        
        <!-- 搜索建议 -->
        <div class="mt-5">
            <h5 class="mb-3">您可能想找的内容：</h5>
            <div class="row">
                <?php if (!empty($categories)): ?>
                    <?php foreach ($categories as $category): ?>
                        <div class="col-md-3 mb-2">
                            <a href="/category/<?= $category['id'] ?>" class="btn btn-outline-primary btn-sm w-100">
                                <?= htmlspecialchars($category['name']) ?>
                            </a>
                        </div>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<?php
$content = ob_get_clean();
$title = '404 - 页面未找到';
require __DIR__ . '/layout.php';
?>