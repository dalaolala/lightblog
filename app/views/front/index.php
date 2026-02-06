<?php
ob_start();
?>

<!-- 首页内容 -->
<div class="row">
    <!-- 侧边栏 -->
    <div class="col-lg-4 order-lg-2">
        <!-- 分类列表 -->
        <div class="card mb-4">
            <div class="card-header">
                <h5 class="mb-0"><i class="fas fa-folder me-2"></i>文章分类</h5>
            </div>
            <div class="card-body">
                <ul class="list-unstyled mb-0">
                    <?php foreach ($categories as $category): ?>
                        <li class="mb-2">
                            <a href="/category/<?= $category['id'] ?>" class="text-decoration-none">
                                <i class="fas fa-folder-open me-2"></i>
                                <?= htmlspecialchars($category['name']) ?>
                                <span class="badge bg-primary ms-2">
                                    <?= $category['post_count'] ?? 0 ?>
                                </span>
                            </a>
                        </li>
                    <?php endforeach; ?>
                </ul>
            </div>
        </div>
        
        <!-- 友情链接 -->
        <?php if (!empty($links)): ?>
        <div class="card mb-4">
            <div class="card-header">
                <h5 class="mb-0"><i class="fas fa-link me-2"></i>友情链接</h5>
            </div>
            <div class="card-body">
                <div class="d-flex flex-wrap gap-2">
                    <?php foreach ($links as $link): ?>
                        <a href="<?= htmlspecialchars($link['url']) ?>" target="_blank" class="btn btn-outline-primary btn-sm" 
                           title="<?= htmlspecialchars($link['description'] ?? '') ?>">
                            <?= htmlspecialchars($link['name']) ?>
                        </a>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
        <?php endif; ?>
        
        <!-- 网站信息 -->
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0"><i class="fas fa-info-circle me-2"></i>网站信息</h5>
            </div>
            <div class="card-body">
                <p class="mb-2"><i class="fas fa-file-alt me-2"></i>文章总数: <?= $totalPosts ?></p>
                <p class="mb-0"><i class="fas fa-calendar me-2"></i>运行时间: <?= date('Y年m月d日') ?></p>
            </div>
        </div>
    </div>
    
    <!-- 文章列表 -->
    <div class="col-lg-8 order-lg-1">
        <h2 class="mb-4">
            <?php if ($categoryId): ?>
                分类: <?= htmlspecialchars($categories[array_search($categoryId, array_column($categories, 'id'))]['name'] ?? '') ?>
            <?php else: ?>
                最新文章
            <?php endif; ?>
            <small class="text-muted">(共 <?= $totalPosts ?> 篇)</small>
        </h2>
        
        <?php if (empty($posts)): ?>
            <div class="alert alert-info">
                <i class="fas fa-info-circle me-2"></i>暂时没有文章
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
                            <?php if ($post['category_name']): ?>
                                <i class="fas fa-folder me-1 ms-3"></i>
                                <a href="/category/<?= $post['category_id'] ?>" class="text-muted">
                                    <?= htmlspecialchars($post['category_name']) ?>
                                </a>
                            <?php endif; ?>
                        </div>
                        
                        <?php if ($post['excerpt']): ?>
                            <div class="card-text"><?= $post['excerpt'] ?></div>
                        <?php else: ?>
                            <div class="card-text post-content"><?= $post['excerpt_html'] ?></div>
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
                                <a class="page-link" href="?page=<?= $currentPage - 1 ?><?= $categoryId ? '&category=' . $categoryId : '' ?>">
                                    上一页
                                </a>
                            </li>
                        <?php endif; ?>
                        
                        <?php for ($i = 1; $i <= $totalPages; $i++): ?>
                            <li class="page-item <?= $i === $currentPage ? 'active' : '' ?>">
                                <a class="page-link" href="?page=<?= $i ?><?= $categoryId ? '&category=' . $categoryId : '' ?>">
                                    <?= $i ?>
                                </a>
                            </li>
                        <?php endfor; ?>
                        
                        <?php if ($currentPage < $totalPages): ?>
                            <li class="page-item">
                                <a class="page-link" href="?page=<?= $currentPage + 1 ?><?= $categoryId ? '&category=' . $categoryId : '' ?>">
                                    下一页
                                </a>
                            </li>
                        <?php endif; ?>
                    </ul>
                </nav>
            <?php endif; ?>
        <?php endif; ?>
    </div>
</div>

<?php
$content = ob_get_clean();
$title = ($settings['site_title'] ?? '我的个人博客') . ' - ' . ($settings['site_slogan'] ?? '分享技术与生活');
require __DIR__ . '/layout.php';
?>