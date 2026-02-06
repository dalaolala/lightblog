<?php
ob_start();
?>

<!-- 导航菜单管理页面 -->
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2><i class="fas fa-bars me-2"></i>导航菜单管理</h2>
    <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#navModal">
        <i class="fas fa-plus me-1"></i>新建菜单
    </button>
</div>

<!-- 菜单列表 -->
<div class="card">
    <div class="card-body">
        <?php if (empty($navigation)): ?>
            <div class="text-center py-5">
                <i class="fas fa-bars fa-3x text-muted mb-3"></i>
                <p class="text-muted">暂无导航菜单</p>
            </div>
        <?php else: ?>
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>菜单标题</th>
                            <th>链接地址</th>
                            <th>排序</th>
                            <th>状态</th>
                            <th>创建时间</th>
                            <th>操作</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($navigation as $nav): ?>
                            <tr>
                                <td><?= htmlspecialchars($nav['title']) ?></td>
                                <td><code><?= htmlspecialchars($nav['url']) ?></code></td>
                                <td><?= $nav['sort_order'] ?></td>
                                <td>
                                    <?php if ($nav['is_active']): ?>
                                        <span class="badge bg-success">启用</span>
                                    <?php else: ?>
                                        <span class="badge bg-secondary">禁用</span>
                                    <?php endif; ?>
                                </td>
                                <td><?= date('Y-m-d', strtotime($nav['created_at'])) ?></td>
                                <td>
                                    <div class="btn-group btn-group-sm">
                                        <button type="button" class="btn btn-outline-primary" 
                                                data-bs-toggle="modal" data-bs-target="#editNavModal<?= $nav['id'] ?>">
                                            编辑
                                        </button>
                                        <button type="button" class="btn btn-outline-danger" 
                                                data-bs-toggle="modal" data-bs-target="#deleteModal<?= $nav['id'] ?>">
                                            删除
                                        </button>
                                    </div>
                                    
                                    <!-- 编辑菜单模态框 -->
                                    <div class="modal fade" id="editNavModal<?= $nav['id'] ?>" tabindex="-1">
                                        <div class="modal-dialog">
                                            <div class="modal-content">
                                                <form method="POST" action="/admin.php?action=save-navigation">
                                                    <input type="hidden" name="csrf_token" value="<?= $csrfToken ?>">
                                                    <input type="hidden" name="id" value="<?= $nav['id'] ?>">
                                                    
                                                    <div class="modal-header">
                                                        <h5 class="modal-title">编辑菜单</h5>
                                                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                                    </div>
                                                    <div class="modal-body">
                                                        <div class="mb-3">
                                                            <label class="form-label">菜单标题 *</label>
                                                            <input type="text" class="form-control" name="title" 
                                                                   value="<?= htmlspecialchars($nav['title']) ?>" required>
                                                        </div>
                                                        <div class="mb-3">
                                                            <label class="form-label">链接地址 *</label>
                                                            <input type="text" class="form-control" name="url" 
                                                                   value="<?= htmlspecialchars($nav['url']) ?>" required>
                                                        </div>
                                                        <div class="mb-3">
                                                            <label class="form-label">排序</label>
                                                            <input type="number" class="form-control" name="sort_order" 
                                                                   value="<?= $nav['sort_order'] ?>">
                                                        </div>
                                                        <div class="mb-3">
                                                            <div class="form-check form-switch">
                                                                <input class="form-check-input" type="checkbox" name="is_active" value="1" 
                                                                       id="navActive<?= $nav['id'] ?>" <?= $nav['is_active'] ? 'checked' : '' ?>>
                                                                <label class="form-check-label" for="navActive<?= $nav['id'] ?>">
                                                                    启用菜单
                                                                </label>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="modal-footer">
                                                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">取消</button>
                                                        <button type="submit" class="btn btn-primary">保存</button>
                                                    </div>
                                                </form>
                                            </div>
                                        </div>
                                    </div>
                                    
                                    <!-- 删除确认模态框 -->
                                    <div class="modal fade" id="deleteModal<?= $nav['id'] ?>" tabindex="-1">
                                        <div class="modal-dialog">
                                            <div class="modal-content">
                                                <div class="modal-header">
                                                    <h5 class="modal-title">确认删除</h5>
                                                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                                </div>
                                                <div class="modal-body">
                                                    确定要删除菜单 "<?= htmlspecialchars($nav['title']) ?>" 吗？
                                                </div>
                                                <div class="modal-footer">
                                                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">取消</button>
                                                    <form method="POST" action="/admin.php?action=delete-navigation" class="d-inline">
                                                        <input type="hidden" name="csrf_token" value="<?= $csrfToken ?>">
                                                        <input type="hidden" name="id" value="<?= $nav['id'] ?>">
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

<!-- 新建菜单模态框 -->
<div class="modal fade" id="navModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <form method="POST" action="/admin.php?action=save-navigation">
                <input type="hidden" name="csrf_token" value="<?= $csrfToken ?>">
                
                <div class="modal-header">
                    <h5 class="modal-title">新建菜单</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">菜单标题 *</label>
                        <input type="text" class="form-control" name="title" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">链接地址 *</label>
                        <input type="text" class="form-control" name="url" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">排序</label>
                        <input type="number" class="form-control" name="sort_order" value="0">
                    </div>
                    <div class="mb-3">
                        <div class="form-check form-switch">
                            <input class="form-check-input" type="checkbox" name="is_active" value="1" checked>
                            <label class="form-check-label">启用菜单</label>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">取消</button>
                    <button type="submit" class="btn btn-primary">创建</button>
                </div>
            </form>
        </div>
    </div>
</div>

<?php
$content = ob_get_clean();
$title = '导航菜单管理';
$activeMenu = 'navigation';
require __DIR__ . '/layout.php';
?>