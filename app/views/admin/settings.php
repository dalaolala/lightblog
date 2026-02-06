<?php
ob_start();
?>

<!-- 网站配置页面 -->
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2><i class="fas fa-cog me-2"></i>网站配置</h2>
</div>

<!-- 配置表单 -->
<div class="card">
    <div class="card-body">
        <form method="POST" action="/admin.php?action=save-settings">
            <input type="hidden" name="csrf_token" value="<?= $csrfToken ?>">
            
            <h4 class="mb-3"><i class="fas fa-info-circle me-2"></i>基本信息设置</h4>
            
            <div class="row">
                <div class="col-md-6">
                    <div class="mb-3">
                        <label class="form-label">网站标题 *</label>
                        <input type="text" class="form-control" name="site_title" 
                               value="<?= htmlspecialchars($settings['site_title'] ?? '') ?>" required>
                        <small class="form-text text-muted">浏览器标签页显示的文字</small>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="mb-3">
                        <label class="form-label">网站副标题</label>
                        <input type="text" class="form-control" name="site_slogan" 
                               value="<?= htmlspecialchars($settings['site_slogan'] ?? '') ?>">
                        <small class="form-text text-muted">显示在 Logo 旁边的标语</small>
                    </div>
                </div>
            </div>
            
            <div class="row">
                <div class="col-md-6">
                    <div class="mb-3">
                        <label class="form-label">网站域名 *</label>
                        <input type="url" class="form-control" name="site_domain" 
                               value="<?= htmlspecialchars($settings['site_domain'] ?? '') ?>" required>
                        <small class="form-text text-muted">用于生成规范的 URL</small>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="mb-3">
                        <label class="form-label">版权信息</label>
                        <input type="text" class="form-control" name="site_copyright" 
                               value="<?= htmlspecialchars($settings['site_copyright'] ?? '') ?>">
                        <small class="form-text text-muted">显示在页脚的版权信息</small>
                    </div>
                </div>
            </div>
            
            <h4 class="mb-3 mt-4"><i class="fas fa-search me-2"></i>SEO 设置</h4>
            
            <div class="mb-3">
                <label class="form-label">网站关键词</label>
                <input type="text" class="form-control" name="site_keywords" 
                       value="<?= htmlspecialchars($settings['site_keywords'] ?? '') ?>">
                <small class="form-text text-muted">用于 &lt;meta name="keywords"&gt;，多个关键词用逗号分隔</small>
            </div>
            
            <div class="mb-3">
                <label class="form-label">网站描述</label>
                <textarea class="form-control" name="site_description" rows="3"><?= htmlspecialchars($settings['site_description'] ?? '') ?></textarea>
                <small class="form-text text-muted">用于 &lt;meta name="description"&gt;</small>
            </div>
            
            <h4 class="mb-3 mt-4"><i class="fas fa-toggle-on me-2"></i>开关设置</h4>
            
            <div class="row">
                <div class="col-md-6">
                    <div class="mb-3">
                        <div class="form-check form-switch">
                            <input class="form-check-input" type="checkbox" name="site_enabled" value="1" 
                                   id="siteEnabled" <?= ($settings['site_enabled'] ?? true) ? 'checked' : '' ?>>
                            <label class="form-check-label" for="siteEnabled">
                                站点开关
                            </label>
                        </div>
                        <small class="form-text text-muted">关闭后前台显示"维护中"页面</small>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="mb-3">
                        <div class="form-check form-switch">
                            <input class="form-check-input" type="checkbox" name="comments_enabled" value="1" 
                                   id="commentsEnabled" <?= ($settings['comments_enabled'] ?? true) ? 'checked' : '' ?>>
                            <label class="form-check-label" for="commentsEnabled">
                                评论开关
                            </label>
                        </div>
                        <small class="form-text text-muted">全局开启或关闭评论功能</small>
                    </div>
                </div>
            </div>
            
            <div class="text-end">
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-save me-1"></i>保存配置
                </button>
            </div>
        </form>
    </div>
</div>

<?php
$content = ob_get_clean();
$title = '网站配置';
$activeMenu = 'settings';
require __DIR__ . '/layout.php';
?>