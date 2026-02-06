<?php
ob_start();
?>

<!-- 评论管理页面 -->
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2><i class="fas fa-comments me-2"></i>评论管理</h2>
    <div class="btn-group">
        <a href="/admin.php?action=comments&status=all" class="btn btn-outline-primary <?= ($_GET['status'] ?? 'all') === 'all' ? 'active' : '' ?>">
            全部评论
        </a>
        <a href="/admin.php?action=comments&status=pending" class="btn btn-outline-warning <?= ($_GET['status'] ?? 'all') === 'pending' ? 'active' : '' ?>">
            待审核
        </a>
        <a href="/admin.php?action=comments&status=approved" class="btn btn-outline-success <?= ($_GET['status'] ?? 'all') === 'approved' ? 'active' : '' ?>">
            已审核
        </a>
    </div>
</div>

<!-- 评论列表 -->
<div class="card">
    <div class="card-body">
        <?php if (empty($comments)): ?>
            <div class="text-center py-5">
                <i class="fas fa-comments fa-3x text-muted mb-3"></i>
                <p class="text-muted">暂无评论</p>
            </div>
        <?php else: ?>
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>评论内容</th>
                            <th>文章标题</th>
                            <th>评论者</th>
                            <th>邮箱</th>
                            <th>状态</th>
                            <th>评论时间</th>
                            <th>操作</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($comments as $comment): ?>
                            <tr>
                                <td>
                                    <div class="comment-content">
                                        <?= nl2br(htmlspecialchars($comment['content'])) ?>
                                    </div>
                                    <?php if (!empty($comment['reply'])): ?>
                                        <div class="reply-content mt-2 p-2 bg-light rounded">
                                            <small class="text-muted">回复：</small>
                                            <?= nl2br(htmlspecialchars($comment['reply'])) ?>
                                        </div>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <?php if ($comment['post_title']): ?>
                                        <a href="/post/<?= $comment['post_id'] ?>" target="_blank" class="text-decoration-none">
                                            <?= htmlspecialchars($comment['post_title']) ?>
                                        </a>
                                    <?php else: ?>
                                        <span class="text-muted">文章已删除</span>
                                    <?php endif; ?>
                                </td>
                                <td><?= htmlspecialchars($comment['author']) ?></td>
                                <td><?= htmlspecialchars($comment['email']) ?></td>
                                <td>
                                    <?php if ($comment['is_approved']): ?>
                                        <span class="badge bg-success">已审核</span>
                                    <?php else: ?>
                                        <span class="badge bg-warning">待审核</span>
                                    <?php endif; ?>
                                </td>
                                <td><?= date('Y-m-d H:i', strtotime($comment['created_at'])) ?></td>
                                <td>
                                    <div class="btn-group btn-group-sm">
                                        <?php if (!$comment['is_approved']): ?>
                                            <form method="POST" action="/admin.php?action=approve-comment" class="d-inline">
                                                <input type="hidden" name="csrf_token" value="<?= $csrfToken ?>">
                                                <input type="hidden" name="id" value="<?= $comment['id'] ?>">
                                                <button type="submit" class="btn btn-outline-success" title="审核通过">
                                                    <i class="fas fa-check"></i>
                                                </button>
                                            </form>
                                        <?php endif; ?>
                                        
                                        <button type="button" class="btn btn-outline-primary" 
                                                data-bs-toggle="modal" data-bs-target="#replyModal<?= $comment['id'] ?>">
                                            <i class="fas fa-reply"></i>
                                        </button>
                                        
                                        <button type="button" class="btn btn-outline-danger" 
                                                data-bs-toggle="modal" data-bs-target="#deleteModal<?= $comment['id'] ?>">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </div>
                                    
                                    <!-- 回复评论模态框 -->
                                    <div class="modal fade" id="replyModal<?= $comment['id'] ?>" tabindex="-1">
                                        <div class="modal-dialog">
                                            <div class="modal-content">
                                                <form method="POST" action="/admin.php?action=reply-comment">
                                                    <input type="hidden" name="csrf_token" value="<?= $csrfToken ?>">
                                                    <input type="hidden" name="id" value="<?= $comment['id'] ?>">
                                                    
                                                    <div class="modal-header">
                                                        <h5 class="modal-title">回复评论</h5>
                                                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                                    </div>
                                                    <div class="modal-body">
                                                        <div class="mb-3">
                                                            <label class="form-label">原评论</label>
                                                            <div class="p-2 bg-light rounded">
                                                                <?= nl2br(htmlspecialchars($comment['content'])) ?>
                                                            </div>
                                                        </div>
                                                        <div class="mb-3">
                                                            <label class="form-label">回复内容</label>
                                                            <textarea class="form-control" name="reply" rows="4" placeholder="请输入回复内容..."><?= htmlspecialchars($comment['reply'] ?? '') ?></textarea>
                                                        </div>
                                                    </div>
                                                    <div class="modal-footer">
                                                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">取消</button>
                                                        <button type="submit" class="btn btn-primary">保存回复</button>
                                                    </div>
                                                </form>
                                            </div>
                                        </div>
                                    </div>
                                    
                                    <!-- 删除确认模态框 -->
                                    <div class="modal fade" id="deleteModal<?= $comment['id'] ?>" tabindex="-1">
                                        <div class="modal-dialog">
                                            <div class="modal-content">
                                                <div class="modal-header">
                                                    <h5 class="modal-title">确认删除</h5>
                                                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                                </div>
                                                <div class="modal-body">
                                                    确定要删除这条评论吗？
                                                </div>
                                                <div class="modal-footer">
                                                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">取消</button>
                                                    <form method="POST" action="/admin.php?action=delete-comment" class="d-inline">
                                                        <input type="hidden" name="csrf_token" value="<?= $csrfToken ?>">
                                                        <input type="hidden" name="id" value="<?= $comment['id'] ?>">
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
        <?php endif; ?>
    </div>
</div>

<?php
$content = ob_get_clean();
$title = '评论管理';
$activeMenu = 'comments';
require __DIR__ . '/layout.php';
?>