<?php
ob_start();
?>

<!-- 仪表盘 -->
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2><i class="fas fa-tachometer-alt me-2"></i>仪表盘</h2>
    <a href="/admin.php?action=edit-post" class="btn btn-primary">
        <i class="fas fa-plus me-1"></i>新建文章
    </a>
</div>

<!-- 统计卡片 -->
<div class="row mb-4">
    <div class="col-md-3">
        <div class="card stat-card bg-primary text-white">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div>
                        <h4><?= $totalPosts ?></h4>
                        <p class="mb-0">文章总数</p>
                    </div>
                    <div class="align-self-center">
                        <i class="fas fa-file-alt fa-2x"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-md-3">
        <div class="card stat-card bg-success text-white">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div>
                        <h4><?= count($categories) ?></h4>
                        <p class="mb-0">分类数量</p>
                    </div>
                    <div class="align-self-center">
                        <i class="fas fa-folder fa-2x"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-md-3">
        <div class="card stat-card bg-warning text-white">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div>
                        <h4><?= $pendingComments ?></h4>
                        <p class="mb-0">待审评论</p>
                    </div>
                    <div class="align-self-center">
                        <i class="fas fa-comments fa-2x"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-md-3">
        <div class="card stat-card bg-info text-white">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div>
                        <h4><?= date('Y-m-d') ?></h4>
                        <p class="mb-0">今日日期</p>
                    </div>
                    <div class="align-self-center">
                        <i class="fas fa-calendar fa-2x"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- 最近文章 -->
<div class="row">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0"><i class="fas fa-clock me-2"></i>最近文章</h5>
            </div>
            <div class="card-body">
                <?php if (empty($recentPosts)): ?>
                    <p class="text-muted">暂无文章</p>
                <?php else: ?>
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>标题</th>
                                    <th>状态</th>
                                    <th>发布时间</th>
                                    <th>操作</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($recentPosts as $post): ?>
                                    <tr>
                                        <td>
                                            <a href="/post/<?= $post['slug'] ?>" target="_blank" class="text-decoration-none">
                                                <?= htmlspecialchars($post['title']) ?>
                                            </a>
                                        </td>
                                        <td>
                                            <span class="badge bg-<?= $post['status'] === 'published' ? 'success' : 'secondary' ?>">
                                                <?= $post['status'] === 'published' ? '已发布' : '草稿' ?>
                                            </span>
                                        </td>
                                        <td><?= date('Y-m-d H:i', strtotime($post['published_at'])) ?></td>
                                        <td>
                                            <a href="/admin.php?action=edit-post&id=<?= $post['id'] ?>" class="btn btn-sm btn-outline-primary">
                                                编辑
                                            </a>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
    
    <!-- 快速操作 -->
    <div class="col-md-4">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0"><i class="fas fa-bolt me-2"></i>快速操作</h5>
            </div>
            <div class="card-body">
                <div class="d-grid gap-2">
                    <a href="/admin.php?action=edit-post" class="btn btn-primary">
                        <i class="fas fa-plus me-1"></i>新建文章
                    </a>
                    <a href="/admin.php?action=categories" class="btn btn-outline-primary">
                        <i class="fas fa-folder me-1"></i>管理分类
                    </a>
                    <a href="/admin.php?action=comments" class="btn btn-outline-warning">
                        <i class="fas fa-comments me-1"></i>审核评论
                    </a>
                    <a href="/" target="_blank" class="btn btn-outline-info">
                        <i class="fas fa-external-link-alt me-1"></i>访问网站
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

<?php
$content = ob_get_clean();
$title = '仪表盘';
$activeMenu = 'dashboard';
$pendingComments = $pendingComments ?? 0;
require __DIR__ . '/layout.php';
?>