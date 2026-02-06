<?php
ob_start();
?>

<!-- 修改密码页面 -->
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2><i class="fas fa-key me-2"></i>修改密码</h2>
    <a href="/admin.php?action=dashboard" class="btn btn-outline-secondary">
        <i class="fas fa-arrow-left me-1"></i>返回仪表盘
    </a>
</div>

<!-- 密码修改表单 -->
<div class="row justify-content-center">
    <div class="col-md-6">
        <div class="card">
            <div class="card-body">
                <form method="POST" action="/admin.php?action=update-password" id="changePasswordForm">
                    <input type="hidden" name="csrf_token" value="<?= $csrfToken ?>">
                    
                    <div class="mb-3">
                        <label for="current_password" class="form-label">当前密码 *</label>
                        <input type="password" class="form-control" id="current_password" name="current_password" 
                               required minlength="6" placeholder="请输入当前密码">
                        <div class="form-text">请输入您当前的登录密码</div>
                    </div>
                    
                    <div class="mb-3">
                        <label for="new_password" class="form-label">新密码 *</label>
                        <input type="password" class="form-control" id="new_password" name="new_password" 
                               required minlength="6" placeholder="请输入新密码">
                        <div class="form-text">密码长度至少6个字符</div>
                    </div>
                    
                    <div class="mb-4">
                        <label for="confirm_password" class="form-label">确认新密码 *</label>
                        <input type="password" class="form-control" id="confirm_password" name="confirm_password" 
                               required minlength="6" placeholder="请再次输入新密码">
                        <div class="form-text">请再次输入新密码以确认</div>
                    </div>
                    
                    <div class="d-grid gap-2">
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save me-1"></i>修改密码
                        </button>
                        <a href="/admin.php?action=dashboard" class="btn btn-outline-secondary">取消</a>
                    </div>
                </form>
            </div>
        </div>
        
        <!-- 密码强度提示 -->
        <div class="card mt-3">
            <div class="card-body">
                <h6 class="card-title"><i class="fas fa-info-circle me-1"></i>密码安全提示</h6>
                <ul class="list-unstyled small text-muted">
                    <li><i class="fas fa-check text-success me-1"></i>密码长度至少6个字符</li>
                    <li><i class="fas fa-check text-success me-1"></i>建议使用字母、数字和符号的组合</li>
                    <li><i class="fas fa-check text-success me-1"></i>避免使用简单或常见的密码</li>
                    <li><i class="fas fa-check text-success me-1"></i>定期更换密码以提高安全性</li>
                </ul>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const form = document.getElementById('changePasswordForm');
    const newPassword = document.getElementById('new_password');
    const confirmPassword = document.getElementById('confirm_password');
    
    // 实时验证密码匹配
    function validatePasswords() {
        if (newPassword.value && confirmPassword.value) {
            if (newPassword.value !== confirmPassword.value) {
                confirmPassword.setCustomValidity('新密码和确认密码不匹配');
            } else {
                confirmPassword.setCustomValidity('');
            }
        }
    }
    
    newPassword.addEventListener('input', validatePasswords);
    confirmPassword.addEventListener('input', validatePasswords);
    
    // 表单提交前的最终验证
    form.addEventListener('submit', function(e) {
        validatePasswords();
        
        if (!form.checkValidity()) {
            e.preventDefault();
            e.stopPropagation();
        }
        
        form.classList.add('was-validated');
    });
});
</script>

<?php
$content = ob_get_clean();
$title = '修改密码';
$activeMenu = 'change-password';
require __DIR__ . '/layout.php';
?>