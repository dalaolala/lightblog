<?php

namespace App\Controllers;

use App\Core\Controller;
use App\Models\Post;
use App\Models\Category;
use App\Models\Comment;
use App\Models\SettingsModel;
use App\Models\LinkModel;

/**
 * 前台控制器
 */
class FrontController extends Controller
{
    private $postModel;
    private $categoryModel;
    private $commentModel;
    private $settingsModel;
    private $linkModel;

    public function __construct()
    {
        parent::__construct();
        $this->postModel = new Post();
        $this->categoryModel = new Category();
        $this->commentModel = new Comment();
        $this->settingsModel = new SettingsModel();
        $this->linkModel = new LinkModel();
    }

    /**
     * 首页 - 文章列表
     */
    public function index(): void
    {
        // 检查站点开关 - 必须在最前面检查
        $settings = $this->settingsModel->getAll();
        if (isset($settings['site_enabled']) && !$settings['site_enabled']) {
            http_response_code(503);
            $this->render('front/maintenance', [
                'settings' => $settings
            ]);
            return;
        }
        
        $page = max(1, (int) ($this->getQuery('page') ?? 1));
        $perPage = 10;
        $categoryId = $this->getQuery('category') ? (int) $this->getQuery('category') : null;
        
        $posts = $this->postModel->getPosts($page, $perPage, $categoryId);
        $totalPosts = $this->postModel->getTotalPosts($categoryId);
        $categories = $this->categoryModel->getAll();
        
        $totalPages = ceil($totalPosts / $perPage);
        
        $this->render('front/index', [
            'posts' => $posts,
            'categories' => $categories,
            'currentPage' => $page,
            'totalPages' => $totalPages,
            'categoryId' => $categoryId,
            'totalPosts' => $totalPosts,
            'settings' => $settings,
            'links' => $this->linkModel->getAll()
        ]);
    }

    /**
     * 文章详情页
     */
    public function post(): void
    {
        // 检查站点开关
        $settings = $this->settingsModel->getAll();
        if (isset($settings['site_enabled']) && !$settings['site_enabled']) {
            http_response_code(503);
            $this->render('front/maintenance', [
                'settings' => $settings
            ]);
            return;
        }
        
        $id = $this->getQuery('id');
        
        if (!$id || !is_numeric($id)) {
            $this->redirect('/');
            return;
        }
        
        $post = $this->postModel->getPostById((int) $id);
        
        if (!$post) {
            http_response_code(404);
            $this->render('front/404', [
                'categories' => $this->categoryModel->getAll(),
                'settings' => $settings
            ]);
            return;
        }
        
        // 增加浏览量
        $this->postModel->incrementViewCount($post['id']);
        
        // 获取评论
        $comments = $this->commentModel->getByPostId($post['id']);
        $categories = $this->categoryModel->getAll();
        
        $this->render('front/post', [
            'post' => $post,
            'comments' => $comments,
            'categories' => $categories,
            'csrfToken' => $this->generateCsrfToken(),
            'settings' => $settings
        ]);
    }

    /**
     * 分类页面
     */
    public function category(): void
    {
        // 检查站点开关
        $settings = $this->settingsModel->getAll();
        if (isset($settings['site_enabled']) && !$settings['site_enabled']) {
            http_response_code(503);
            $this->render('front/maintenance', [
                'settings' => $settings
            ]);
            return;
        }
        
        $id = $this->getQuery('id');
        
        if (!$id || !is_numeric($id)) {
            $this->redirect('/');
            return;
        }
        
        $category = $this->categoryModel->getById((int) $id);
        
        if (!$category) {
            http_response_code(404);
            $this->render('front/404', [
                'categories' => $this->categoryModel->getAll(),
                'settings' => $settings
            ]);
            return;
        }
        
        $page = max(1, (int) ($this->getQuery('page') ?? 1));
        $perPage = 10;
        
        $posts = $this->postModel->getPosts($page, $perPage, $category['id']);
        $totalPosts = $this->postModel->getTotalPosts($category['id']);
        $categories = $this->categoryModel->getAll();
        
        $totalPages = ceil($totalPosts / $perPage);
        
        $this->render('front/category', [
            'category' => $category,
            'posts' => $posts,
            'categories' => $categories,
            'currentPage' => $page,
            'totalPages' => $totalPages,
            'totalPosts' => $totalPosts,
            'settings' => $settings
        ]);
    }

    /**
     * 提交评论
     */
    public function submitComment(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect('/');
            return;
        }
        
        // 验证CSRF令牌
        if (!$this->validateCsrf()) {
            $_SESSION['error'] = '安全令牌验证失败';
            $this->redirectBack();
            return;
        }
        
        $postId = (int) $this->getPost('post_id');
        $authorName = trim($this->getPost('author_name', ''));
        $authorEmail = trim($this->getPost('author_email', ''));
        $content = trim($this->getPost('content', ''));
        
        $data = [
            'post_id' => $postId,
            'author_name' => $authorName,
            'author_email' => $authorEmail,
            'content' => $content
        ];
        
        // 验证评论
        $errors = $this->commentModel->validate($data);
        
        if (!empty($errors)) {
            $_SESSION['error'] = implode(', ', $errors);
            $_SESSION['form_data'] = $data;
            $this->redirectBack();
            return;
        }
        
        // 防刷验证
        $ip = $_SERVER['REMOTE_ADDR'] ?? '';
        if ($this->commentModel->isSpam($ip, $content, $postId)) {
            $_SESSION['error'] = '请勿重复提交评论';
            $this->redirectBack();
            return;
        }
        
        // 创建评论
        if ($this->commentModel->create($data)) {
            $_SESSION['success'] = '评论提交成功，等待审核';
        } else {
            $_SESSION['error'] = '评论提交失败，请稍后重试';
        }
        
        $this->redirectBack();
    }

    /**
     * 重定向回上一页
     */
    private function redirectBack(): void
    {
        $referer = $_SERVER['HTTP_REFERER'] ?? '/';
        $this->redirect($referer);
    }
}