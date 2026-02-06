<?php
ob_start();
?>

<!-- 分类管理页面 -->
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2><i class="fas fa-folder me-2"></i>分类管理</h2>
    <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#categoryModal">
        <i class="fas fa-plus me-1"></i>新建分类
    </button>
</div>

<!-- 分类列表 -->
<div class="card">
    <div class="card-body">
        <?php if (empty($categories)): ?>
            <div class="text-center py-5">
                <i class="fas fa-folder fa-3x text-muted mb-3"></i>
                <p class="text-muted">暂无分类</p>
            </div>
        <?php else: ?>
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>名称</th>
                            <th>Slug</th>
                            <th>描述</th>
                            <th>文章数量</th>
                            <th>创建时间</th>
                            <th>操作</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($categories as $category): ?>
                            <tr>
                                <td><?= htmlspecialchars($category['name']) ?></td>
                                <td><code><?= htmlspecialchars($category['slug']) ?></code></td>
                                <td><?= htmlspecialchars($category['description'] ?? '') ?></td>
                                <td>
                                    <span class="badge bg-primary">
                                        <?= $categoryModel->getPostCount($category['id']) ?>
                                    </span>
                                </td>
                                <td><?= date('Y-m-d', strtotime($category['created_at'])) ?></td>
                                <td>
                                    <div class="btn-group btn-group-sm">
                                        <button type="button" class="btn btn-outline-primary" 
                                                data-bs-toggle="modal" data-bs-target="#editCategoryModal<?= $category['id'] ?>">
                                            编辑
                                        </button>
                                        <button type="button" class="btn btn-outline-danger" 
                                                data-bs-toggle="modal" data-bs-target="#deleteModal<?= $category['id'] ?>">
                                            删除
                                        </button>
                                    </div>
                                    
                                    <!-- 编辑分类模态框 -->
                                    <div class="modal fade" id="editCategoryModal<?= $category['id'] ?>" tabindex="-1">
                                        <div class="modal-dialog">
                                            <div class="modal-content">
                                                <form method="POST" action="/admin.php?action=save-category">
                                                    <input type="hidden" name="csrf_token" value="<?= $csrfToken ?>">
                                                    <input type="hidden" name="id" value="<?= $category['id'] ?>">
                                                    
                                                    <div class="modal-header">
                                                        <h5 class="modal-title">编辑分类</h5>
                                                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                                    </div>
                                                    <div class="modal-body">
                                                        <div class="mb-3">
                                                            <label class="form-label">分类名称 *</label>
                                                            <input type="text" class="form-control" name="name" 
                                                                   value="<?= htmlspecialchars($category['name']) ?>" required>
                                                        </div>
                                                        <div class="mb-3">
                                                            <label class="form-label">分类描述</label>
                                                            <textarea class="form-control" name="description" rows="3"><?= htmlspecialchars($category['description'] ?? '') ?></textarea>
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
                                    <div class="modal fade" id="deleteModal<?= $category['id'] ?>" tabindex="-1">
                                        <div class="modal-dialog">
                                            <div class="modal-content">
                                                <div class="modal-header">
                                                    <h5 class="modal-title">确认删除</h5>
                                                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                                </div>
                                                <div class="modal-body">
                                                    确定要删除分类 "<?= htmlspecialchars($category['name']) ?>" 吗？
                                                    <?php if ($categoryModel->getPostCount($category['id']) > 0): ?>
                                                        <div class="alert alert-warning mt-2">
                                                            <i class="fas fa-exclamation-triangle me-1"></i>
                                                            该分类下还有文章，删除后这些文章将变为未分类状态。
                                                        </div>
                                                    <?php endif; ?>
                                                </div>
                                                <div class="modal-footer">
                                                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">取消</button>
                                                    <form method="POST" action="/admin.php?action=delete-category" class="d-inline">
                                                        <input type="hidden" name="csrf_token" value="<?= $csrfToken ?>">
                                                        <input type="hidden" name="id" value="<?= $category['id'] ?>">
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

<!-- 新建分类模态框 -->
<div class="modal fade" id="categoryModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <form method="POST" action="/admin.php?action=save-category">
                <input type="hidden" name="csrf_token" value="<?= $csrfToken ?>">
                
                <div class="modal-header">
                    <h5 class="modal-title">新建分类</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">分类名称 *</label>
                        <input type="text" class="form-control" name="name" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">分类描述</label>
                        <textarea class="form-control" name="description" rows="3"></textarea>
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
$title = '分类管理';
$activeMenu = 'categories';
require __DIR__ . '/layout.php';
?>