-- 轻量级博客系统数据库设计
-- 数据库名: blog_system
-- 字符集: utf8mb4

CREATE DATABASE IF NOT EXISTS blog_system CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE blog_system;

-- 用户表 (管理员)
CREATE TABLE users (
    id INT PRIMARY KEY AUTO_INCREMENT,
    username VARCHAR(50) UNIQUE NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    password_hash VARCHAR(255) NOT NULL,
    display_name VARCHAR(100) NOT NULL,
    role ENUM('admin', 'editor') DEFAULT 'editor',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    is_active BOOLEAN DEFAULT TRUE
) ENGINE=InnoDB;

-- 分类表
CREATE TABLE categories (
    id INT PRIMARY KEY AUTO_INCREMENT,
    name VARCHAR(100) NOT NULL,
    slug VARCHAR(100) UNIQUE NOT NULL,
    description TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- 文章表
CREATE TABLE posts (
    id INT PRIMARY KEY AUTO_INCREMENT,
    title VARCHAR(255) NOT NULL,
    slug VARCHAR(255) UNIQUE NOT NULL,
    content LONGTEXT NOT NULL,
    content_type ENUM('plain', 'markdown') DEFAULT 'plain',
    excerpt TEXT,
    category_id INT,
    author_id INT NOT NULL,
    status ENUM('published', 'draft') DEFAULT 'draft',
    featured_image VARCHAR(500),
    view_count INT DEFAULT 0,
    published_at TIMESTAMP NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (category_id) REFERENCES categories(id) ON DELETE SET NULL,
    FOREIGN KEY (author_id) REFERENCES users(id) ON DELETE CASCADE,
    INDEX idx_category (category_id),
    INDEX idx_status_published (status, published_at),
    INDEX idx_author (author_id)
) ENGINE=InnoDB;

-- 评论表
CREATE TABLE comments (
    id INT PRIMARY KEY AUTO_INCREMENT,
    post_id INT NOT NULL,
    author_name VARCHAR(100) NOT NULL,
    author_email VARCHAR(100) NOT NULL,
    content TEXT NOT NULL,
    ip_address VARCHAR(45),
    user_agent TEXT,
    is_approved BOOLEAN DEFAULT FALSE,
    parent_id INT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (post_id) REFERENCES posts(id) ON DELETE CASCADE,
    FOREIGN KEY (parent_id) REFERENCES comments(id) ON DELETE CASCADE,
    INDEX idx_post (post_id),
    INDEX idx_approved (is_approved)
) ENGINE=InnoDB;



-- 插入默认管理员用户 (密码: admin123)
INSERT IGNORE INTO users (username, email, password_hash, display_name, role) VALUES 
('admin', 'admin@blog.com', '$2y$10$NhM2rNKt1njeSaUj.eHKi.D6qkPFSF1TA4w4nl3TZgbw3.vDUQJGi', '系统管理员', 'admin');

-- 插入默认分类
INSERT INTO categories (name, slug, description) VALUES 
('技术教程', 'tutorial', '技术相关的教程文章'),
('生活随笔', 'life', '生活感悟和随笔'),
('新闻资讯', 'news', '行业新闻和资讯');

-- 网站配置表
CREATE TABLE settings (
    id INT PRIMARY KEY AUTO_INCREMENT,
    setting_key VARCHAR(100) UNIQUE NOT NULL,
    setting_value TEXT,
    setting_type ENUM('string', 'boolean', 'integer', 'json') DEFAULT 'string',
    description TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_key (setting_key)
) ENGINE=InnoDB;

-- 导航菜单表
CREATE TABLE navigation (
    id INT PRIMARY KEY AUTO_INCREMENT,
    title VARCHAR(100) NOT NULL,
    url VARCHAR(500) NOT NULL,
    sort_order INT DEFAULT 0,
    is_active BOOLEAN DEFAULT TRUE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_sort (sort_order),
    INDEX idx_active (is_active)
) ENGINE=InnoDB;

-- 友情链接表
CREATE TABLE links (
    id INT PRIMARY KEY AUTO_INCREMENT,
    name VARCHAR(100) NOT NULL,
    url VARCHAR(500) NOT NULL,
    description TEXT,
    logo VARCHAR(500),
    sort_order INT DEFAULT 0,
    is_active BOOLEAN DEFAULT TRUE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_sort (sort_order),
    INDEX idx_active (is_active)
) ENGINE=InnoDB;

-- 系统日志表
CREATE TABLE system_logs (
    id INT PRIMARY KEY AUTO_INCREMENT,
    user_id INT NULL,
    action VARCHAR(100) NOT NULL,
    description TEXT,
    ip_address VARCHAR(45),
    user_agent TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL,
    INDEX idx_user (user_id),
    INDEX idx_action (action),
    INDEX idx_created (created_at)
) ENGINE=InnoDB;

-- 插入默认网站配置
INSERT INTO settings (setting_key, setting_value, setting_type, description) VALUES 
('site_title', '我的个人博客', 'string', '网站标题'),
('site_slogan', '分享技术与生活', 'string', '网站副标题/标语'),
('site_domain', 'http://blog.999.cc', 'string', '网站域名'),
('site_copyright', '© 2025 我的博客. 保留所有权利.', 'string', '版权信息'),
('site_keywords', '博客,技术,生活,教程', 'string', 'SEO关键词'),
('site_description', '一个分享技术与生活感悟的个人博客', 'string', 'SEO描述'),
('site_enabled', '1', 'boolean', '站点开关'),
('comments_enabled', '1', 'boolean', '评论开关');

-- 插入默认导航菜单
INSERT INTO navigation (title, url, sort_order) VALUES 
('首页', '/', 0),
('技术教程', '/category/1', 1),
('生活随笔', '/category/2', 2),
('新闻资讯', '/category/3', 3);

-- 插入示例友情链接
INSERT INTO links (name, url, description, sort_order) VALUES 
('百度', 'https://www.baidu.com', '全球最大的中文搜索引擎', 1),
('腾讯', 'https://www.qq.com', '中国领先的互联网综合服务提供商', 2),
('阿里云', 'https://www.aliyun.com', '全球领先的云计算服务商', 3);