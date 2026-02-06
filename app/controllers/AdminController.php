<?php

namespace App\Controllers;

use App\Core\Controller;
use App\Core\Auth;
use App\Models\Post;
use App\Models\Category;
use App\Models\Comment;
use App\Models\LogModel;

/**
 * 后台控制器
 */
class AdminController extends Controller
{
    private $auth;
    private $postModel;
    private $categoryModel;
    private $commentModel;
    private $logModel;

    public function __construct()
    {
        parent::__construct();
        $this->auth = new Auth();
        $this->postModel = new Post();
        $this->categoryModel = new Category();
        $this->commentModel = new Comment();
        $this->logModel = new LogModel();
        
        // 要求登录验证
        $this->auth->requireLogin();
    }

    /**
     * 仪表盘
     */
    public function dashboard(): void
    {
        $totalPosts = $this->postModel->getTotalPosts();
        $pendingComments = $this->commentModel->getPendingCount();
        $categories = $this->categoryModel->getAll();
        
        // 获取最近文章
        $recentPosts = $this->postModel->getPosts(1, 5);
        
        $this->render('admin/dashboard', [
            'totalPosts' => $totalPosts,
            'pendingComments' => $pendingComments,
            'categories' => $categories,
            'recentPosts' => $recentPosts
        ]);
    }

    /**
     * 文章管理页面
     */
    public function posts(): void
    {
        $page = max(1, (int) ($this->getQuery('page') ?? 1));
        $perPage = 10;
        
        // 获取所有文章（包括草稿）
        $sql = "SELECT p.*, c.name as category_name, u.display_name as author_name 
                FROM posts p 
                LEFT JOIN categories c ON p.category_id = c.id 
                LEFT JOIN users u ON p.author_id = u.id 
                ORDER BY p.created_at DESC 
                LIMIT ? OFFSET ?";
        
        $offset = ($page - 1) * $perPage;
        $posts = $this->db->fetchAll($sql, [$perPage, $offset]);
        
        $totalPosts = (int) $this->db->fetchColumn("SELECT COUNT(*) FROM posts");
        $totalPages = ceil($totalPosts / $perPage);
        
        $categories = $this->categoryModel->getAll();
        
        $this->render('admin/posts', [
            'posts' => $posts,
            'categories' => $categories,
            'currentPage' => $page,
            'totalPages' => $totalPages,
            'csrfToken' => $this->generateCsrfToken()
        ]);
    }

    /**
     * 创建/编辑文章页面
     */
    public function editPost(): void
    {
        $id = $this->getQuery('id');
        $post = null;
        
        if ($id) {
            $post = $this->db->fetch("SELECT * FROM posts WHERE id = ?", [$id]);
            if (!$post) {
                $_SESSION['error'] = '文章不存在';
                $this->redirect('/admin.php?action=posts');
                return;
            }
        }
        
        $categories = $this->categoryModel->getAll();
        
        $this->render('admin/edit-post', [
            'post' => $post,
            'categories' => $categories,
            'csrfToken' => $this->generateCsrfToken()
        ]);
    }

    /**
     * 保存文章
     */
    public function savePost(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect('/admin.php?action=posts');
            return;
        }
        
        // 验证CSRF令牌
        if (!$this->validateCsrf()) {
            $_SESSION['error'] = '安全令牌验证失败';
            $this->redirect('/admin.php?action=posts');
            return;
        }
        
        $id = $this->getPost('id');
        $title = trim($this->getPost('title', ''));
        $content = trim($this->getPost('content', ''));
        $excerpt = trim($this->getPost('excerpt', ''));
        $contentType = $this->getPost('content_type', 'plain');
        $categoryId = $this->getPost('category_id') ? (int) $this->getPost('category_id') : null;
        $status = $this->getPost('status', 'draft');
        
        // 验证数据
        if (empty($title) || empty($content)) {
            $_SESSION['error'] = '标题和内容不能为空';
            $_SESSION['form_data'] = $_POST;
            $this->redirect('/admin.php?action=edit-post' . ($id ? '&id=' . $id : ''));
            return;
        }
        
        // 如果分类ID为空，使用默认分类
        if ($categoryId === null || $categoryId <= 0) {
            // 获取第一个可用的分类ID
            $firstCategory = $this->categoryModel->getAll();
            if (!empty($firstCategory)) {
                $categoryId = (int) $firstCategory[0]['id'];
            } else {
                $_SESSION['error'] = '没有可用的分类，请先创建分类';
                $_SESSION['form_data'] = $_POST;
                $this->redirect('/admin.php?action=edit-post' . ($id ? '&id=' . $id : ''));
                return;
            }
        }
        
        // 生成slug
        $slug = $this->postModel->generateSlug($title);
        
        $data = [
            'title' => $title,
            'slug' => $slug,
            'content' => $content,
            'content_type' => $contentType,
            'excerpt' => $excerpt,
            'category_id' => $categoryId,
            'status' => $status,
            'author_id' => $_SESSION['user_id']
        ];
        
        if ($id) {
            // 更新文章
            if ($this->postModel->update((int) $id, $data)) {
                $_SESSION['success'] = '文章更新成功';
                // 记录日志
                $this->logModel->log($_SESSION['user_id'] ?? null, 'update_post', '更新文章: ' . $title);
            } else {
                $_SESSION['error'] = '文章更新失败';
            }
        } else {
            // 创建文章
            if ($this->postModel->create($data)) {
                $_SESSION['success'] = '文章创建成功';
                // 记录日志
                $this->logModel->log($_SESSION['user_id'] ?? null, 'create_post', '创建文章: ' . $title);
            } else {
                $_SESSION['error'] = '文章创建失败';
            }
        }
        
        $this->redirect('/admin.php?action=posts');
    }

    /**
     * 删除文章
     */
    public function deletePost(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect('/admin.php?action=posts');
            return;
        }
        
        // 验证CSRF令牌
        if (!$this->validateCsrf()) {
            $_SESSION['error'] = '安全令牌验证失败';
            $this->redirect('/admin.php?action=posts');
            return;
        }
        
        $id = (int) $this->getPost('id');
        
        if ($this->postModel->delete($id)) {
            $_SESSION['success'] = '文章删除成功';
            // 记录日志
            $this->logModel->log($_SESSION['user_id'] ?? null, 'delete_post', '删除文章ID: ' . $id);
        } else {
            $_SESSION['error'] = '文章删除失败';
        }
        
        $this->redirect('/admin.php?action=posts');
    }

    /**
     * 分类管理页面
     */
    public function categories(): void
    {
        $categories = $this->categoryModel->getAll();
        
        $this->render('admin/categories', [
            'categories' => $categories,
            'categoryModel' => $this->categoryModel,
            'csrfToken' => $this->generateCsrfToken()
        ]);
    }

    /**
     * 保存分类
     */
    public function saveCategory(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect('/admin.php?action=categories');
            return;
        }
        
        // 验证CSRF令牌
        if (!$this->validateCsrf()) {
            $_SESSION['error'] = '安全令牌验证失败';
            $this->redirect('/admin.php?action=categories');
            return;
        }
        
        $id = $this->getPost('id');
        $name = trim($this->getPost('name', ''));
        $description = trim($this->getPost('description', ''));
        
        if (empty($name)) {
            $_SESSION['error'] = '分类名称不能为空';
            $this->redirect('/admin.php?action=categories');
            return;
        }
        
        // 生成slug
        $slug = $this->categoryModel->generateSlug($name);
        
        $data = [
            'name' => $name,
            'slug' => $slug,
            'description' => $description
        ];
        
        if ($id) {
            // 更新分类
            if ($this->categoryModel->update((int) $id, $data)) {
                $_SESSION['success'] = '分类更新成功';
                // 记录日志
                $this->logModel->log($_SESSION['user_id'] ?? null, 'update_category', '更新分类: ' . $name);
            } else {
                $_SESSION['error'] = '分类更新失败';
            }
        } else {
            // 创建分类
            if ($this->categoryModel->create($data)) {
                $_SESSION['success'] = '分类创建成功';
                // 记录日志
                $this->logModel->log($_SESSION['user_id'] ?? null, 'create_category', '创建分类: ' . $name);
            } else {
                $_SESSION['error'] = '分类创建失败';
            }
        }
        
        $this->redirect('/admin.php?action=categories');
    }

    /**
     * 删除分类
     */
    public function deleteCategory(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect('/admin.php?action=categories');
            return;
        }
        
        // 验证CSRF令牌
        if (!$this->validateCsrf()) {
            $_SESSION['error'] = '安全令牌验证失败';
            $this->redirect('/admin.php?action=categories');
            return;
        }
        
        $id = (int) $this->getPost('id');
        
        // 检查分类下是否有文章
        $postCount = $this->categoryModel->getPostCount($id);
        if ($postCount > 0) {
            $_SESSION['error'] = '该分类下还有文章，无法删除';
            $this->redirect('/admin.php?action=categories');
            return;
        }
        
        if ($this->categoryModel->delete($id)) {
            $_SESSION['success'] = '分类删除成功';
            // 记录日志
            $this->logModel->log($_SESSION['user_id'] ?? null, 'delete_category', '删除分类ID: ' . $id);
        } else {
            $_SESSION['error'] = '分类删除失败';
        }
        
        $this->redirect('/admin.php?action=categories');
    }

    /**
     * 评论管理页面
     */
    public function comments(): void
    {
        $status = $this->getQuery('status', 'all');
        
        // 构建查询条件
        $where = "";
        $params = [];
        
        switch ($status) {
            case 'pending':
                $where = "WHERE c.is_approved = 0";
                break;
            case 'approved':
                $where = "WHERE c.is_approved = 1";
                break;
            case 'all':
            default:
                $where = "";
                break;
        }
        
        $comments = $this->db->fetchAll(
            "SELECT c.*, p.title as post_title 
             FROM comments c 
             LEFT JOIN posts p ON c.post_id = p.id 
             {$where}
             ORDER BY c.created_at DESC"
        );
        
        // 确保评论数据字段名称正确
        foreach ($comments as &$comment) {
            if (!isset($comment['author']) && isset($comment['author_name'])) {
                $comment['author'] = $comment['author_name'];
            }
            if (!isset($comment['email']) && isset($comment['author_email'])) {
                $comment['email'] = $comment['author_email'];
            }
        }
        
        $this->render('admin/comments', [
            'comments' => $comments,
            'csrfToken' => $this->generateCsrfToken()
        ]);
    }

    /**
     * 审核评论
     */
    public function approveComment(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect('/admin.php?action=comments');
            return;
        }
        
        // 验证CSRF令牌
        if (!$this->validateCsrf()) {
            $_SESSION['error'] = '安全令牌验证失败';
            $this->redirect('/admin.php?action=comments');
            return;
        }
        
        $id = (int) $this->getPost('id');
        
        if ($this->commentModel->approve($id)) {
            $_SESSION['success'] = '评论审核通过';
        } else {
            $_SESSION['error'] = '评论审核失败';
        }
        
        $this->redirect('/admin.php?action=comments');
    }

    /**
     * 删除评论
     */
    public function deleteComment(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect('/admin.php?action=comments');
            return;
        }
        
        // 验证CSRF令牌
        if (!$this->validateCsrf()) {
            $_SESSION['error'] = '安全令牌验证失败';
            $this->redirect('/admin.php?action=comments');
            return;
        }
        
        $id = (int) $this->getPost('id');
        
        if ($this->commentModel->delete($id)) {
            $_SESSION['success'] = '评论删除成功';
        } else {
            $_SESSION['error'] = '评论删除失败';
        }
        
        $this->redirect('/admin.php?action=comments');
    }

    /**
     * 修改密码页面
     */
    public function changePassword(): void
    {
        $user = $this->auth->getUser();
        
        $this->render('admin/change-password', [
            'user' => $user,
            'csrfToken' => $this->generateCsrfToken()
        ]);
    }

    /**
     * 更新密码
     */
    public function updatePassword(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect('/admin.php?action=change-password');
            return;
        }
        
        // 验证CSRF令牌
        if (!$this->validateCsrf()) {
            $_SESSION['error'] = '安全令牌验证失败';
            $this->redirect('/admin.php?action=change-password');
            return;
        }
        
        $currentPassword = $this->getPost('current_password', '');
        $newPassword = $this->getPost('new_password', '');
        $confirmPassword = $this->getPost('confirm_password', '');
        
        // 验证输入
        if (empty($currentPassword) || empty($newPassword) || empty($confirmPassword)) {
            $_SESSION['error'] = '所有字段都必须填写';
            $this->redirect('/admin.php?action=change-password');
            return;
        }
        
        // 验证新密码和确认密码是否匹配
        if ($newPassword !== $confirmPassword) {
            $_SESSION['error'] = '新密码和确认密码不匹配';
            $this->redirect('/admin.php?action=change-password');
            return;
        }
        
        // 验证新密码强度
        if (!$this->auth->validatePassword($newPassword)) {
            $_SESSION['error'] = '新密码长度至少需要6个字符';
            $this->redirect('/admin.php?action=change-password');
            return;
        }
        
        // 更新密码
        $userId = $_SESSION['user_id'];
        if ($this->auth->updatePassword($userId, $currentPassword, $newPassword)) {
            $_SESSION['success'] = '密码修改成功';
            $this->redirect('/admin.php?action=dashboard');
        } else {
            $_SESSION['error'] = '当前密码不正确或修改失败';
            $this->redirect('/admin.php?action=change-password');
        }
    }
}