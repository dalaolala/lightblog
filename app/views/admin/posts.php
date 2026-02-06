<?php
ob_start();
?>

<!-- 文章管理页面 -->
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2><i class="fas fa-file-alt me-2"></i>文章管理</h2>
    <a href="/admin.php?action=edit-post" class="btn btn-primary">
        <i class="fas fa-plus me-1"></i>新建文章
    </a>
</div>

<!-- 文章列表 -->
<div class="card">
    <div class="card-body">
        <?php if (empty($posts)): ?>
            <div class="text-center py-5">
                <i class="fas fa-file-alt fa-3x text-muted mb-3"></i>
                <p class="text-muted">暂无文章</p>
                <a href="/admin.php?action=edit-post" class="btn btn-primary">
                    <i class="fas fa-plus me-1"></i>创建第一篇文章
                </a>
            </div>
        <?php else: ?>
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>标题</th>
                            <th>分类</th>
                            <th>状态</th>
                            <th>发布时间</th>
                            <th>浏览量</th>
                            <th>操作</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($posts as $post): ?>
                            <tr>
                                <td>
                                    <a href="/post/<?= $post['slug'] ?>" target="_blank" class="text-decoration-none">
                                        <?= htmlspecialchars($post['title']) ?>
                                    </a>
                                </td>
                                <td><?= htmlspecialchars($post['category_name'] ?? '未分类') ?></td>
                                <td>
                                    <span class="badge bg-<?= $post['status'] === 'published' ? 'success' : 'secondary' ?>">
                                        <?= $post['status'] === 'published' ? '已发布' : '草稿' ?>
                                    </span>
                                </td>
                                <td><?= date('Y-m-d H:i', strtotime($post['published_at'])) ?></td>
                                <td><?= $post['view_count'] ?></td>
                                <td>
                                    <div class="btn-group btn-group-sm">
                                        <a href="/admin.php?action=edit-post&id=<?= $post['id'] ?>" class="btn btn-outline-primary">
                                            编辑
                                        </a>
                                        <button type="button" class="btn btn-outline-danger" data-bs-toggle="modal" data-bs-target="#deleteModal<?= $post['id'] ?>">
                                            删除
                                        </button>
                                    </div>
                                    
                                    <!-- 删除确认模态框 -->
                                    <div class="modal fade" id="deleteModal<?= $post['id'] ?>" tabindex="-1">
                                        <div class="modal-dialog">
                                            <div class="modal-content">
                                                <div class="modal-header">
                                                    <h5 class="modal-title">确认删除</h5>
                                                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                                </div>
                                                <div class="modal-body">
                                                    确定要删除文章 "<?= htmlspecialchars($post['title']) ?>" 吗？此操作不可逆。
                                                </div>
                                                <div class="modal-footer">
                                                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">取消</button>
                                                    <form method="POST" action="/admin.php?action=delete-post" class="d-inline">
                                                        <input type="hidden" name="csrf_token" value="<?= $csrfToken ?>">
                                                        <input type="hidden" name="id" value="<?= $post['id'] ?>">
                                                        <button type="submit" class="btn btn-danger">确认删除</button>
                                                    </form>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
            
            <!-- 分页 -->
            <?php if ($totalPages > 1): ?>
                <nav aria-label="文章分页" class="mt-4">
                    <ul class="pagination justify-content-center">
                        <?php if ($currentPage > 1): ?>
                            <li class="page-item">
                                <a class="page-link" href="?action=posts&page=<?= $currentPage - 1 ?>">
                                    上一页
                                </a>
                            </li>
                        <?php endif; ?>
                        
                        <?php for ($i = 1; $i <= $totalPages; $i++): ?>
                            <li class="page-item <?= $i === $currentPage ? 'active' : '' ?>">
                                <a class="page-link" href="?action=posts&page=<?= $i ?>">
                                    <?= $i ?>
                                </a>
                            </li>
                        <?php endfor; ?>
                        
                        <?php if ($currentPage < $totalPages): ?>
                            <li class="page-item">
                                <a class="page-link" href="?action=posts&page=<?= $currentPage + 1 ?>">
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
$title = '文章管理';
$activeMenu = 'posts';
require __DIR__ . '/layout.php';
?>