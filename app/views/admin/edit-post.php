<?php
ob_start();
?>

<!-- 编辑文章页面 -->
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2>
        <i class="fas fa-<?= $post ? 'edit' : 'plus' ?> me-2"></i>
        <?= $post ? '编辑文章' : '新建文章' ?>
    </h2>
    <a href="/admin.php?action=posts" class="btn btn-outline-secondary">
        <i class="fas fa-arrow-left me-1"></i>返回列表
    </a>
</div>

<!-- 文章编辑表单 -->
<div class="card">
    <div class="card-body">
        <form method="POST" action="/admin.php?action=save-post">
            <input type="hidden" name="csrf_token" value="<?= $csrfToken ?>">
            <?php if ($post): ?>
                <input type="hidden" name="id" value="<?= $post['id'] ?>">
            <?php endif; ?>
            
            <div class="row">
                <div class="col-md-8">
                    <!-- 标题 -->
                    <div class="mb-3">
                        <label for="title" class="form-label">文章标题 *</label>
                        <input type="text" class="form-control" id="title" name="title" 
                               value="<?= htmlspecialchars($post['title'] ?? '') ?>" required>
                    </div>
                    
                    <!-- 内容类型 -->
                    <div class="mb-3">
                        <label class="form-label">内容格式</label>
                        <div class="form-check form-check-inline">
                            <input class="form-check-input" type="radio" name="content_type" id="content_type_plain" value="plain" 
                                   <?= (!isset($post['content_type']) || ($post['content_type'] ?? 'plain') === 'plain') ? 'checked' : '' ?>>
                            <label class="form-check-label" for="content_type_plain">纯文本</label>
                        </div>
                        <div class="form-check form-check-inline">
                            <input class="form-check-input" type="radio" name="content_type" id="content_type_markdown" value="markdown" 
                                   <?= ($post['content_type'] ?? '') === 'markdown' ? 'checked' : '' ?>>
                            <label class="form-check-label" for="content_type_markdown">Markdown</label>
                        </div>
                    </div>
                    
                    <!-- 内容 -->
                    <div class="mb-3">
                        <label for="content" class="form-label">文章内容 *</label>
                        <textarea class="form-control" id="content" name="content" rows="15" required><?= htmlspecialchars($post['content'] ?? '') ?></textarea>
                        <div class="form-text">
                            <span id="format-help">支持Markdown语法</span>
                            <a href="#" id="markdown-help" class="ms-2" data-bs-toggle="modal" data-bs-target="#markdownModal">
                                <i class="fas fa-question-circle"></i> Markdown语法帮助
                            </a>
                        </div>
                    </div>
                    
                    <!-- 实时预览 -->
                    <div class="mb-3">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <label class="form-label mb-0">实时预览</label>
                            <button type="button" class="btn btn-sm btn-outline-secondary" id="toggle-preview">
                                <i class="fas fa-eye me-1"></i>显示预览
                            </button>
                        </div>
                        <div class="preview-container border rounded p-3" id="preview-container" style="display: none;">
                            <div id="content-preview"></div>
                        </div>
                    </div>
                    
                    <!-- 摘要 -->
                    <div class="mb-3">
                        <label for="excerpt" class="form-label">文章摘要</label>
                        <textarea class="form-control" id="excerpt" name="excerpt" rows="3"><?= htmlspecialchars($post['excerpt'] ?? '') ?></textarea>
                        <div class="form-text">如果不填写，将自动从内容中截取前200个字符</div>
                    </div>
                </div>
                
                <div class="col-md-4">
                    <!-- 发布设置 -->
                    <div class="card mb-3">
                        <div class="card-header">
                            <h6 class="mb-0"><i class="fas fa-cog me-1"></i>发布设置</h6>
                        </div>
                        <div class="card-body">
                            <div class="mb-3">
                                <label class="form-label">状态</label>
                                <select class="form-select" name="status">
                                    <option value="draft" <?= ($post['status'] ?? 'draft') === 'draft' ? 'selected' : '' ?>>草稿</option>
                                    <option value="published" <?= ($post['status'] ?? '') === 'published' ? 'selected' : '' ?>>已发布</option>
                                </select>
                            </div>
                            
                            <div class="mb-3">
                                <label class="form-label">分类</label>
                                <select class="form-select" name="category_id">
                                    <option value="">未分类</option>
                                    <?php foreach ($categories as $category): ?>
                                        <option value="<?= $category['id'] ?>" 
                                                <?= ($post['category_id'] ?? '') == $category['id'] ? 'selected' : '' ?>>
                                            <?= htmlspecialchars($category['name']) ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            
                            <?php if ($post): ?>
                                <div class="small text-muted">
                                    <p><strong>创建时间:</strong> <?= date('Y-m-d H:i', strtotime($post['created_at'])) ?></p>
                                    <p><strong>更新时间:</strong> <?= date('Y-m-d H:i', strtotime($post['updated_at'])) ?></p>
                                    <p><strong>浏览量:</strong> <?= $post['view_count'] ?></p>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>
                    
                    <!-- 操作按钮 -->
                    <div class="d-grid gap-2">
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save me-1"></i>保存文章
                        </button>
                        <a href="/admin.php?action=posts" class="btn btn-outline-secondary">
                            取消
                        </a>
                    </div>
                </div>
            </div>
        </form>
    </div>
</div>

<!-- Markdown语法帮助模态框 -->
<div class="modal fade" id="markdownModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Markdown语法帮助</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="row">
                    <div class="col-md-6">
                        <h6>基础语法</h6>
                        <table class="table table-sm">
                            <tr><th>语法</th><th>效果</th></tr>
                            <tr><td># 标题</td><td>一级标题</td></tr>
                            <tr><td>## 标题</td><td>二级标题</td></tr>
                            <tr><td>**粗体**</td><td><strong>粗体</strong></td></tr>
                            <tr><td>*斜体*</td><td><em>斜体</em></td></tr>
                            <tr><td>`代码`</td><td><code>代码</code></td></tr>
                            <tr><td>- 列表项</td><td>• 列表项</td></tr>
                        </table>
                    </div>
                    <div class="col-md-6">
                        <h6>高级语法</h6>
                        <table class="table table-sm">
                            <tr><th>语法</th><th>效果</th></tr>
                            <tr><td>[链接](url)</td><td><a href="#">链接</a></td></tr>
                            <tr><td>![图片](url)</td><td>图片</td></tr>
                            <tr><td>> 引用</td><td>引用块</td></tr>
                            <tr><td>---</td><td>水平线</td></tr>
                            <tr><td>```代码块```</td><td>代码块</td></tr>
                        </table>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">关闭</button>
            </div>
        </div>
    </div>
</div>

<script>
// 实时预览功能
document.addEventListener('DOMContentLoaded', function() {
    const contentTextarea = document.getElementById('content');
    const previewContainer = document.getElementById('preview-container');
    const contentPreview = document.getElementById('content-preview');
    const togglePreviewBtn = document.getElementById('toggle-preview');
    const formatHelp = document.getElementById('format-help');
    const contentTypeRadios = document.querySelectorAll('input[name="content_type"]');
    
    // 更新格式帮助文本
    function updateFormatHelp() {
        const selectedType = document.querySelector('input[name="content_type"]:checked').value;
        if (selectedType === 'markdown') {
            formatHelp.textContent = '支持Markdown语法';
        } else {
            formatHelp.textContent = '纯文本格式';
        }
    }
    
    // 内容类型变化监听
    contentTypeRadios.forEach(radio => {
        radio.addEventListener('change', updateFormatHelp);
    });
    
    // 切换预览
    togglePreviewBtn.addEventListener('click', function() {
        const isVisible = previewContainer.style.display !== 'none';
        
        if (isVisible) {
            previewContainer.style.display = 'none';
            togglePreviewBtn.innerHTML = '<i class="fas fa-eye me-1"></i>显示预览';
        } else {
            previewContainer.style.display = 'block';
            togglePreviewBtn.innerHTML = '<i class="fas fa-eye-slash me-1"></i>隐藏预览';
            updatePreview();
        }
    });
    
    // 更新预览内容
    function updatePreview() {
        const content = contentTextarea.value;
        const contentType = document.querySelector('input[name="content_type"]:checked').value;
        
        if (contentType === 'markdown') {
            // 简单的Markdown预览（实际项目中可以使用更完善的Markdown库）
            let html = content
                .replace(/\*\*(.*?)\*\*/g, '<strong>$1</strong>')
                .replace(/\*(.*?)\*/g, '<em>$1</em>')
                .replace(/`(.*?)`/g, '<code>$1</code>')
                .replace(/\n/g, '<br>');
            
            contentPreview.innerHTML = html;
        } else {
            contentPreview.innerHTML = content.replace(/\n/g, '<br>');
        }
    }
    
    // 监听输入变化
    contentTextarea.addEventListener('input', function() {
        if (previewContainer.style.display !== 'none') {
            updatePreview();
        }
    });
    
    // 初始化
    updateFormatHelp();
});
</script>

<?php
$content = ob_get_clean();
$title = ($post ? '编辑文章' : '新建文章') . ' - 后台管理';
$activeMenu = 'posts';
require __DIR__ . '/layout.php';
?>