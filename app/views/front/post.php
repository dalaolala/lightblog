<?php
ob_start();
?>

<!-- 文章详情页 -->
<div class="row">
    <div class="col-lg-8">
        <article class="card">
            <div class="card-body">
                <!-- 文章标题 -->
                <h1 class="card-title"><?= htmlspecialchars($post['title']) ?></h1>
                
                <!-- 文章元信息 -->
                <div class="text-muted small mb-4">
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
                
                <!-- 文章内容 -->
                <div class="post-content">
                    <?= $post['content_html'] ?? nl2br(htmlspecialchars($post['content'])) ?>
                </div>
            </div>
        </article>
        
        <!-- 评论区域 -->
        <?php if ($settings['comments_enabled'] ?? true): ?>
        <div class="card mt-4">
            <div class="card-header">
                <h5 class="mb-0"><i class="fas fa-comments me-2"></i>评论 (<?= count($comments) ?>)</h5>
            </div>
            
            <div class="card-body">
                <!-- 评论列表 -->
                <?php if (empty($comments)): ?>
                    <p class="text-muted">暂无评论，快来发表第一条评论吧！</p>
                <?php else: ?>
                    <?php foreach ($comments as $comment): ?>
                        <div class="comment mb-3 pb-3 border-bottom">
                            <div class="d-flex justify-content-between align-items-start">
                                <div>
                                    <strong><?= htmlspecialchars($comment['author_name']) ?></strong>
                                    <small class="text-muted ms-2"><?= date('Y-m-d H:i', strtotime($comment['created_at'])) ?></small>
                                </div>
                            </div>
                            <p class="mb-0 mt-2"><?= nl2br(htmlspecialchars($comment['content'])) ?></p>
                        </div>
                    <?php endforeach; ?>
                <?php endif; ?>
                
                <!-- 评论表单 -->
                <div class="comment-form p-3 mt-3 rounded">
                    <h6 class="mb-3">发表评论</h6>
                    <form method="POST" action="/comment/submit">
                        <input type="hidden" name="csrf_token" value="<?= $csrfToken ?>">
                        <input type="hidden" name="post_id" value="<?= $post['id'] ?>">
                        
                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label for="author_name" class="form-label">姓名 *</label>
                                <input type="text" class="form-control" id="author_name" name="author_name" 
                                       value="<?= $_SESSION['form_data']['author_name'] ?? '' ?>" required>
                            </div>
                            <div class="col-md-6">
                                <label for="author_email" class="form-label">邮箱 *</label>
                                <input type="email" class="form-control" id="author_email" name="author_email" 
                                       value="<?= $_SESSION['form_data']['author_email'] ?? '' ?>" required>
                            </div>
                        </div>
                        
                        <div class="mb-3">
                            <label for="content" class="form-label">评论内容 *</label>
                            <textarea class="form-control" id="content" name="content" rows="4" 
                                      required><?= $_SESSION['form_data']['content'] ?? '' ?></textarea>
                            <div class="form-text">评论内容至少需要5个字符</div>
                        </div>
                        
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-paper-plane me-1"></i>提交评论
                        </button>
                    </form>
                    
                    <?php unset($_SESSION['form_data']); ?>
                </div>
            </div>
        </div>
        <?php else: ?>
        <div class="card mt-4">
            <div class="card-body text-center">
                <p class="text-muted"><i class="fas fa-comment-slash me-2"></i>评论功能已关闭</p>
            </div>
        </div>
        <?php endif; ?>
    </div>
    
    <!-- 侧边栏 -->
    <div class="col-lg-4">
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
                            </a>
                        </li>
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
$title = htmlspecialchars($post['title']) . ' - 轻量级博客系统';
require __DIR__ . '/layout.php';
?>