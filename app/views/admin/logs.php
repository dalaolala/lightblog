<?php
ob_start();
?>

<!-- 系统日志页面 -->
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2><i class="fas fa-history me-2"></i>系统日志</h2>
    <div class="btn-group">
        <button type="button" class="btn btn-outline-warning" data-bs-toggle="modal" data-bs-target="#cleanupModal">
            <i class="fas fa-trash-alt me-1"></i>清理旧日志
        </button>
    </div>
</div>

<!-- 日志统计 -->
<div class="row mb-4">
    <div class="col-md-4">
        <div class="card bg-primary text-white">
            <div class="card-body">
                <h5 class="card-title">总日志数</h5>
                <h3 class="card-text"><?= number_format($totalLogs) ?></h3>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card bg-success text-white">
            <div class="card-body">
                <h5 class="card-title">当前页</h5>
                <h3 class="card-text"><?= $currentPage ?>/<?= $totalPages ?></h3>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card bg-info text-white">
            <div class="card-body">
                <h5 class="card-title">每页显示</h5>
                <h3 class="card-text">50 条</h3>
            </div>
        </div>
    </div>
</div>

<!-- 日志列表 -->
<div class="card">
    <div class="card-body">
        <?php if (empty($logs)): ?>
            <div class="text-center py-5">
                <i class="fas fa-history fa-3x text-muted mb-3"></i>
                <p class="text-muted">暂无系统日志</p>
            </div>
        <?php else: ?>
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>时间</th>
                            <th>操作用户</th>
                            <th>操作类型</th>
                            <th>描述</th>
                            <th>IP地址</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($logs as $log): ?>
                            <tr>
                                <td>
                                    <small><?= date('Y-m-d H:i:s', strtotime($log['created_at'])) ?></small>
                                </td>
                                <td>
                                    <?php if ($log['username']): ?>
                                        <span class="badge bg-primary"><?= htmlspecialchars($log['display_name'] ?? $log['username']) ?></span>
                                    <?php else: ?>
                                        <span class="badge bg-secondary">系统</span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <span class="badge bg-info"><?= htmlspecialchars($log['action']) ?></span>
                                </td>
                                <td><?= htmlspecialchars($log['description'] ?? '') ?></td>
                                <td><code><?= htmlspecialchars($log['ip_address']) ?></code></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </div>
</div>

<!-- 分页 -->
<?php if ($totalPages > 1): ?>
    <nav class="mt-4">
        <ul class="pagination justify-content-center">
            <?php if ($currentPage > 1): ?>
                <li class="page-item">
                    <a class="page-link" href="?action=logs&page=<?= $currentPage - 1 ?>">
                        上一页
                    </a>
                </li>
            <?php endif; ?>
            
            <?php for ($i = 1; $i <= $totalPages; $i++): ?>
                <li class="page-item <?= $i === $currentPage ? 'active' : '' ?>">
                    <a class="page-link" href="?action=logs&page=<?= $i ?>">
                        <?= $i ?>
                    </a>
                </li>
            <?php endfor; ?>
            
            <?php if ($currentPage < $totalPages): ?>
                <li class="page-item">
                    <a class="page-link" href="?action=logs&page=<?= $currentPage + 1 ?>">
                        下一页
                    </a>
                </li>
            <?php endif; ?>
        </ul>
    </nav>
<?php endif; ?>

<!-- 清理日志模态框 -->
<div class="modal fade" id="cleanupModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <form method="POST" action="/admin.php?action=cleanup-logs">
                <input type="hidden" name="csrf_token" value="<?= $csrfToken ?>">
                
                <div class="modal-header">
                    <h5 class="modal-title">清理旧日志</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="alert alert-warning">
                        <i class="fas fa-exclamation-triangle me-2"></i>
                        此操作将永久删除指定天数前的日志记录，不可恢复！
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">清理天数</label>
                        <select class="form-select" name="days">
                            <option value="30">30天前</option>
                            <option value="60" selected>60天前</option>
                            <option value="90">90天前</option>
                            <option value="180">180天前</option>
                            <option value="365">365天前</option>
                        </select>
                        <small class="form-text text-muted">选择要清理多少天前的日志记录</small>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">取消</button>
                    <button type="submit" class="btn btn-danger">确认清理</button>
                </div>
            </form>
        </div>
    </div>
</div>

<?php
$content = ob_get_clean();
$title = '系统日志';
$activeMenu = 'logs';
require __DIR__ . '/layout.php';
?>