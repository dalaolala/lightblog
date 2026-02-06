<?php
ob_start();
?>

<!-- 管理员管理页面 -->
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2><i class="fas fa-users me-2"></i>管理员管理</h2>
    <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#userModal">
        <i class="fas fa-plus me-1"></i>新建管理员
    </button>
</div>

<!-- 管理员列表 -->
<div class="card">
    <div class="card-body">
        <?php if (empty($users)): ?>
            <div class="text-center py-5">
                <i class="fas fa-users fa-3x text-muted mb-3"></i>
                <p class="text-muted">暂无管理员</p>
            </div>
        <?php else: ?>
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>用户名</th>
                            <th>显示名称</th>
                            <th>邮箱</th>
                            <th>角色</th>
                            <th>状态</th>
                            <th>创建时间</th>
                            <th>操作</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($users as $user): ?>
                            <tr>
                                <td><?= htmlspecialchars($user['username']) ?></td>
                                <td><?= htmlspecialchars($user['display_name']) ?></td>
                                <td><?= htmlspecialchars($user['email']) ?></td>
                                <td>
                                    <?php if ($user['role'] === 'admin'): ?>
                                        <span class="badge bg-danger">超级管理员</span>
                                    <?php else: ?>
                                        <span class="badge bg-primary">编辑</span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <?php if ($user['is_active']): ?>
                                        <span class="badge bg-success">正常</span>
                                    <?php else: ?>
                                        <span class="badge bg-secondary">禁用</span>
                                    <?php endif; ?>
                                </td>
                                <td><?= date('Y-m-d', strtotime($user['created_at'])) ?></td>
                                <td>
                                    <div class="btn-group btn-group-sm">
                                        <button type="button" class="btn btn-outline-primary" 
                                                data-bs-toggle="modal" data-bs-target="#editUserModal<?= $user['id'] ?>">
                                            编辑
                                        </button>
                                        <button type="button" class="btn btn-outline-warning" 
                                                data-bs-toggle="modal" data-bs-target="#passwordModal<?= $user['id'] ?>">
                                            改密
                                        </button>
                                        <?php if ($user['id'] !== ($_SESSION['user_id'] ?? 0)): ?>
                                            <button type="button" class="btn btn-outline-danger" 
                                                    data-bs-toggle="modal" data-bs-target="#deleteModal<?= $user['id'] ?>">
                                                删除
                                            </button>
                                        <?php endif; ?>
                                    </div>
                                    
                                    <!-- 编辑用户模态框 -->
                                    <div class="modal fade" id="editUserModal<?= $user['id'] ?>" tabindex="-1">
                                        <div class="modal-dialog">
                                            <div class="modal-content">
                                                <form method="POST" action="/admin.php?action=save-user">
                                                    <input type="hidden" name="csrf_token" value="<?= $csrfToken ?>">
                                                    <input type="hidden" name="id" value="<?= $user['id'] ?>">
                                                    
                                                    <div class="modal-header">
                                                        <h5 class="modal-title">编辑管理员</h5>
                                                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                                    </div>
                                                    <div class="modal-body">
                                                        <div class="mb-3">
                                                            <label class="form-label">用户名 *</label>
                                                            <input type="text" class="form-control" name="username" 
                                                                   value="<?= htmlspecialchars($user['username']) ?>" required>
                                                        </div>
                                                        <div class="mb-3">
                                                            <label class="form-label">显示名称 *</label>
                                                            <input type="text" class="form-control" name="display_name" 
                                                                   value="<?= htmlspecialchars($user['display_name']) ?>" required>
                                                        </div>
                                                        <div class="mb-3">
                                                            <label class="form-label">邮箱 *</label>
                                                            <input type="email" class="form-control" name="email" 
                                                                   value="<?= htmlspecialchars($user['email']) ?>" required>
                                                        </div>
                                                        <div class="mb-3">
                                                            <label class="form-label">角色</label>
                                                            <select class="form-select" name="role">
                                                                <option value="editor" <?= $user['role'] === 'editor' ? 'selected' : '' ?>>编辑</option>
                                                                <option value="admin" <?= $user['role'] === 'admin' ? 'selected' : '' ?>>超级管理员</option>
                                                            </select>
                                                        </div>
                                                        <div class="mb-3">
                                                            <div class="form-check form-switch">
                                                                <input class="form-check-input" type="checkbox" name="is_active" value="1" 
                                                                       id="userActive<?= $user['id'] ?>" <?= $user['is_active'] ? 'checked' : '' ?>>
                                                                <label class="form-check-label" for="userActive<?= $user['id'] ?>">
                                                                    启用账户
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
                                    
                                    <!-- 修改密码模态框 -->
                                    <div class="modal fade" id="passwordModal<?= $user['id'] ?>" tabindex="-1">
                                        <div class="modal-dialog">
                                            <div class="modal-content">
                                                <form method="POST" action="/admin.php?action=change-user-password">
                                                    <input type="hidden" name="csrf_token" value="<?= $csrfToken ?>">
                                                    <input type="hidden" name="id" value="<?= $user['id'] ?>">
                                                    
                                                    <div class="modal-header">
                                                        <h5 class="modal-title">修改密码</h5>
                                                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                                    </div>
                                                    <div class="modal-body">
                                                        <div class="mb-3">
                                                            <label class="form-label">新密码 *</label>
                                                            <input type="password" class="form-control" name="password" required>
                                                            <small class="form-text text-muted">密码长度至少6位</small>
                                                        </div>
                                                        <div class="mb-3">
                                                            <label class="form-label">确认密码 *</label>
                                                            <input type="password" class="form-control" name="confirm_password" required>
                                                        </div>
                                                    </div>
                                                    <div class="modal-footer">
                                                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">取消</button>
                                                        <button type="submit" class="btn btn-primary">修改密码</button>
                                                    </div>
                                                </form>
                                            </div>
                                        </div>
                                    </div>
                                    
                                    <!-- 删除确认模态框 -->
                                    <?php if ($user['id'] !== ($_SESSION['user_id'] ?? 0)): ?>
                                        <div class="modal fade" id="deleteModal<?= $user['id'] ?>" tabindex="-1">
                                            <div class="modal-dialog">
                                                <div class="modal-content">
                                                    <div class="modal-header">
                                                        <h5 class="modal-title">确认删除</h5>
                                                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                                    </div>
                                                    <div class="modal-body">
                                                        确定要删除管理员 "<?= htmlspecialchars($user['display_name']) ?>" 吗？
                                                        <div class="alert alert-warning mt-2">
                                                            <i class="fas fa-exclamation-triangle me-1"></i>
                                                            此操作不可恢复！
                                                        </div>
                                                    </div>
                                                    <div class="modal-footer">
                                                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">取消</button>
                                                        <form method="POST" action="/admin.php?action=delete-user" class="d-inline">
                                                            <input type="hidden" name="csrf_token" value="<?= $csrfToken ?>">
                                                            <input type="hidden" name="id" value="<?= $user['id'] ?>">
                                                            <button type="submit" class="btn btn-danger">确认删除</button>
                                                        </form>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </div>
</div>

<!-- 新建用户模态框 -->
<div class="modal fade" id="userModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <form method="POST" action="/admin.php?action=save-user">
                <input type="hidden" name="csrf_token" value="<?= $csrfToken ?>">
                
                <div class="modal-header">
                    <h5 class="modal-title">新建管理员</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">用户名 *</label>
                        <input type="text" class="form-control" name="username" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">显示名称 *</label>
                        <input type="text" class="form-control" name="display_name" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">邮箱 *</label>
                        <input type="email" class="form-control" name="email" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">密码 *</label>
                        <input type="password" class="form-control" name="password" required>
                        <small class="form-text text-muted">密码长度至少6位</small>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">确认密码 *</label>
                        <input type="password" class="form-control" name="confirm_password" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">角色</label>
                        <select class="form-select" name="role">
                            <option value="editor">编辑</option>
                            <option value="admin">超级管理员</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <div class="form-check form-switch">
                            <input class="form-check-input" type="checkbox" name="is_active" value="1" checked>
                            <label class="form-check-label">启用账户</label>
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
$title = '管理员管理';
$activeMenu = 'admin-users';
require __DIR__ . '/layout.php';
?>