<?php
ob_start();
?>

<!-- 分类页面 -->
<div class="row">
    <!-- 文章列表 -->
    <div class="col-lg-8">
        <h2 class="mb-4">
            <i class="fas fa-folder me-2"></i>
            分类: <?= htmlspecialchars($category['name']) ?>
            <small class="text-muted">(共 <?= $totalPosts ?> 篇)</small>
        </h2>
        
        <?php if (empty($posts)): ?>
            <div class="alert alert-info">
                <i class="fas fa-info-circle me-2"></i>该分类下暂时没有文章
            </div>
        <?php else: ?>
            <?php foreach ($posts as $post): ?>
                <article class="card post-card mb-4">
                    <div class="card-body">
                        <h3 class="card-title">
                            <a href="/post/<?= $post['id'] ?>" class="text-decoration-none">
                                <?= htmlspecialchars($post['title']) ?>
                            </a>
                        </h3>
                        
                        <div class="text-muted small mb-3">
                            <i class="fas fa-user me-1"></i><?= htmlspecialchars($post['author_name']) ?>
                            <i class="fas fa-clock me-1 ms-3"></i><?= date('Y-m-d H:i', strtotime($post['published_at'])) ?>
                            <i class="fas fa-eye me-1 ms-3"></i><?= $post['view_count'] ?> 浏览
                        </div>
                        
                        <?php if ($post['excerpt']): ?>
                            <p class="card-text"><?= nl2br(htmlspecialchars($post['excerpt'])) ?></p>
                        <?php else: ?>
                            <p class="card-text"><?= nl2br(htmlspecialchars(mb_substr(strip_tags($post['content']), 0, 200))) ?>...</p>
                        <?php endif; ?>
                        
                        <a href="/post/<?= $post['id'] ?>" class="btn btn-primary btn-sm">
                            阅读全文 <i class="fas fa-arrow-right ms-1"></i>
                        </a>
                    </div>
                </article>
            <?php endforeach; ?>
            
            <!-- 分页 -->
            <?php if ($totalPages > 1): ?>
                <nav aria-label="文章分页">
                    <ul class="pagination justify-content-center">
                        <?php if ($currentPage > 1): ?>
                            <li class="page-item">
                                <a class="page-link" href="?page=<?= $currentPage - 1 ?>">
                                    上一页
                                </a>
                            </li>
                        <?php endif; ?>
                        
                        <?php for ($i = 1; $i <= $totalPages; $i++): ?>
                            <li class="page-item <?= $i === $currentPage ? 'active' : '' ?>">
                                <a class="page-link" href="?page=<?= $i ?>">
                                    <?= $i ?>
                                </a>
                            </li>
                        <?php endfor; ?>
                        
                        <?php if ($currentPage < $totalPages): ?>
                            <li class="page-item">
                                <a class="page-link" href="?page=<?= $currentPage + 1 ?>">
                                    下一页
                                </a>
                            </li>
                        <?php endif; ?>
                    </ul>
                </nav>
            <?php endif; ?>
        <?php endif; ?>
    </div>
    
    <!-- 侧边栏 -->
    <div class="col-lg-4">
        <!-- 分类描述 -->
        <div class="card mb-4">
            <div class="card-header">
                <h5 class="mb-0"><i class="fas fa-info-circle me-2"></i>分类信息</h5>
            </div>
            <div class="card-body">
                <?php if ($category['description']): ?>
                    <p><?= nl2br(htmlspecialchars($category['description'])) ?></p>
                <?php else: ?>
                    <p class="text-muted">暂无描述</p>
                <?php endif; ?>
                <p class="mb-0"><strong>文章总数:</strong> <?= $totalPosts ?></p>
            </div>
        </div>
        
        <!-- 分类列表 -->
        <div class="card mb-4">
            <div class="card-header">
                <h5 class="mb-0"><i class="fas fa-folder me-2"></i>其他分类</h5>
            </div>
            <div class="card-body">
                <ul class="list-unstyled mb-0">
                    <?php foreach ($categories as $cat): ?>
                        <?php if ($cat['id'] !== $category['id']): ?>
                            <li class="mb-2">
                                <a href="/category/<?= $cat['id'] ?>" class="text-decoration-none">
                                    <i class="fas fa-folder-open me-2"></i>
                                    <?= htmlspecialchars($cat['name']) ?>
                                </a>
                            </li>
                        <?php endif; ?>
                    <?php endforeach; ?>
                </ul>
            </div>
        </div>
        
        <!-- 返回首页 -->
        <div class="card">
            <div class="card-body text-center">
                <a href="/" class="btn btn-outline-primary">
                    <i class="fas fa-home me-1"></i>返回首页
                </a>
            </div>
        </div>
    </div>
</div>

<?php
$content = ob_get_clean();
$title = htmlspecialchars($category['name']) . ' - 分类 - 轻量级博客系统';
require __DIR__ . '/layout.php';
?>