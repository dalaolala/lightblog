<?php
ob_start();
?>

<!-- 友情链接管理页面 -->
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2><i class="fas fa-link me-2"></i>友情链接管理</h2>
    <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#linkModal">
        <i class="fas fa-plus me-1"></i>新建链接
    </button>
</div>

<!-- 链接列表 -->
<div class="card">
    <div class="card-body">
        <?php if (empty($links)): ?>
            <div class="text-center py-5">
                <i class="fas fa-link fa-3x text-muted mb-3"></i>
                <p class="text-muted">暂无友情链接</p>
            </div>
        <?php else: ?>
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>网站名称</th>
                            <th>链接地址</th>
                            <th>描述</th>
                            <th>Logo</th>
                            <th>排序</th>
                            <th>状态</th>
                            <th>创建时间</th>
                            <th>操作</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($links as $link): ?>
                            <tr>
                                <td><?= htmlspecialchars($link['name']) ?></td>
                                <td><a href="<?= htmlspecialchars($link['url']) ?>" target="_blank"><?= htmlspecialchars($link['url']) ?></a></td>
                                <td><?= htmlspecialchars($link['description'] ?? '') ?></td>
                                <td>
                                    <?php if (!empty($link['logo'])): ?>
                                        <img src="<?= htmlspecialchars($link['logo']) ?>" alt="Logo" style="max-width: 50px; max-height: 30px;">
                                    <?php else: ?>
                                        <span class="text-muted">无</span>
                                    <?php endif; ?>
                                </td>
                                <td><?= $link['sort_order'] ?></td>
                                <td>
                                    <?php if ($link['is_active']): ?>
                                        <span class="badge bg-success">启用</span>
                                    <?php else: ?>
                                        <span class="badge bg-secondary">禁用</span>
                                    <?php endif; ?>
                                </td>
                                <td><?= date('Y-m-d', strtotime($link['created_at'])) ?></td>
                                <td>
                                    <div class="btn-group btn-group-sm">
                                        <button type="button" class="btn btn-outline-primary" 
                                                data-bs-toggle="modal" data-bs-target="#editLinkModal<?= $link['id'] ?>">
                                            编辑
                                        </button>
                                        <button type="button" class="btn btn-outline-danger" 
                                                data-bs-toggle="modal" data-bs-target="#deleteModal<?= $link['id'] ?>">
                                            删除
                                        </button>
                                    </div>
                                    
                                    <!-- 编辑链接模态框 -->
                                    <div class="modal fade" id="editLinkModal<?= $link['id'] ?>" tabindex="-1">
                                        <div class="modal-dialog">
                                            <div class="modal-content">
                                                <form method="POST" action="/admin.php?action=save-link">
                                                    <input type="hidden" name="csrf_token" value="<?= $csrfToken ?>">
                                                    <input type="hidden" name="id" value="<?= $link['id'] ?>">
                                                    
                                                    <div class="modal-header">
                                                        <h5 class="modal-title">编辑友情链接</h5>
                                                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                                    </div>
                                                    <div class="modal-body">
                                                        <div class="mb-3">
                                                            <label class="form-label">网站名称 *</label>
                                                            <input type="text" class="form-control" name="name" 
                                                                   value="<?= htmlspecialchars($link['name']) ?>" required>
                                                        </div>
                                                        <div class="mb-3">
                                                            <label class="form-label">链接地址 *</label>
                                                            <input type="url" class="form-control" name="url" 
                                                                   value="<?= htmlspecialchars($link['url']) ?>" required>
                                                        </div>
                                                        <div class="mb-3">
                                                            <label class="form-label">描述</label>
                                                            <textarea class="form-control" name="description" rows="3"><?= htmlspecialchars($link['description'] ?? '') ?></textarea>
                                                        </div>
                                                        <div class="mb-3">
                                                            <label class="form-label">Logo URL</label>
                                                            <input type="url" class="form-control" name="logo" 
                                                                   value="<?= htmlspecialchars($link['logo'] ?? '') ?>">
                                                        </div>
                                                        <div class="mb-3">
                                                            <label class="form-label">排序</label>
                                                            <input type="number" class="form-control" name="sort_order" 
                                                                   value="<?= $link['sort_order'] ?>">
                                                        </div>
                                                        <div class="mb-3">
                                                            <div class="form-check form-switch">
                                                                <input class="form-check-input" type="checkbox" name="is_active" value="1" 
                                                                       id="linkActive<?= $link['id'] ?>" <?= $link['is_active'] ? 'checked' : '' ?>>
                                                                <label class="form-check-label" for="linkActive<?= $link['id'] ?>">
                                                                    启用链接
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
                                    <div class="modal fade" id="deleteModal<?= $link['id'] ?>" tabindex="-1">
                                        <div class="modal-dialog">
                                            <div class="modal-content">
                                                <div class="modal-header">
                                                    <h5 class="modal-title">确认删除</h5>
                                                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                                </div>
                                                <div class="modal-body">
                                                    确定要删除友情链接 "<?= htmlspecialchars($link['name']) ?>" 吗？
                                                </div>
                                                <div class="modal-footer">
                                                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">取消</button>
                                                    <form method="POST" action="/admin.php?action=delete-link" class="d-inline">
                                                        <input type="hidden" name="csrf_token" value="<?= $csrfToken ?>">
                                                        <input type="hidden" name="id" value="<?= $link['id'] ?>">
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

<!-- 新建链接模态框 -->
<div class="modal fade" id="linkModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <form method="POST" action="/admin.php?action=save-link">
                <input type="hidden" name="csrf_token" value="<?= $csrfToken ?>">
                
                <div class="modal-header">
                    <h5 class="modal-title">新建友情链接</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">网站名称 *</label>
                        <input type="text" class="form-control" name="name" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">链接地址 *</label>
                        <input type="url" class="form-control" name="url" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">描述</label>
                        <textarea class="form-control" name="description" rows="3"></textarea>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Logo URL</label>
                        <input type="url" class="form-control" name="logo">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">排序</label>
                        <input type="number" class="form-control" name="sort_order" value="0">
                    </div>
                    <div class="mb-3">
                        <div class="form-check form-switch">
                            <input class="form-check-input" type="checkbox" name="is_active" value="1" checked>
                            <label class="form-check-label">启用链接</label>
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
$title = '友情链接管理';
$activeMenu = 'links';
require __DIR__ . '/layout.php';
?>