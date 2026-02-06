# 轻量级原生PHP博客系统

## 项目结构
```
blog-system/
├── app/                    # 应用核心代码
│   ├── controllers/        # 控制器
│   ├── models/            # 数据模型
│   ├── views/             # 视图模板
│   │   ├── front/         # 前台模板
│   │   └── admin/         # 后台模板
│   └── core/              # 核心框架
│       ├── Database.php   # 数据库连接类
│       ├── Router.php     # 路由分发器
│       ├── Controller.php # 基础控制器
│       └── Auth.php       # 认证类
├── public/                # 公开目录
│   ├── index.php          # 入口文件
│   ├── admin.php          # 后台入口
│   ├── assets/            # 静态资源
│   │   ├── css/
│   │   ├── js/
│   │   └── images/
├── config/                # 配置文件
│   └── database.php
├── uploads/               # 文件上传目录
├── vendor/                # Composer依赖（可选）
├── database.sql           # 数据库脚本
└── .htaccess              # Apache配置
```

## 技术特性
- 原生PHP 8.0+，无框架依赖
- MVC架构设计
- PDO预处理语句，防止SQL注入
- Session管理
- 分页功能
- 简单的富文本编辑器
- Bootstrap 5 UI框架

## 安装说明

### 自动安装向导（推荐）
1. 访问 `http://your-domain.com/install.php` 启动安装向导
2. 按照步骤完成安装：
   - **欢迎页面**：确认系统要求
   - **数据库配置**：填写数据库连接信息
   - **管理员设置**：设置管理员用户名、邮箱和显示名称（密码自动设置为 `admin123`）
   - **网站配置**：设置网站标题和域名
   - **完成安装**：系统自动完成所有配置

### 手动安装（备选）
1. 导入 `database.sql` 到MySQL数据库
2. 配置 `config/database.php` 中的数据库连接信息
3. 设置Web服务器根目录为 `public/`
4. 访问 `http://your-domain.com` 查看前台
5. 访问 `http://your-domain.com/admin.php` 进入后台

### 默认管理员账号
- **用户名**：admin
- **密码**：admin123

**重要提示**：安装完成后请及时登录后台修改默认密码！

## 功能特性

### 前台功能
- 文章列表与分页
- 文章详情页
- 分类浏览
- 评论系统（可开关）
- 站点维护模式（可开关）

### 后台管理
- 文章管理（增删改查）
- 分类管理
- 评论审核
- 系统设置
  - 站点开关
  - 评论开关
  - 网站基本信息配置
- 链接管理
- 日志管理

### 系统特性
- 原生PHP 8.0+，无框架依赖
- MVC架构设计
- PDO预处理语句，防止SQL注入
- Session管理
- CSRF令牌保护
- 密码哈希加密
- Bootstrap 5 UI框架

## 配置说明

### 站点设置
在后台管理系统设置中可配置：
- 站点标题
- 站点域名
- 站点开关（启用/维护模式）
- 评论开关（启用/禁用）

### 数据库配置
配置文件位于 `config/database.php`，包含以下参数：
- 数据库主机
- 数据库名称
- 数据库用户名
- 数据库密码
- 数据库端口

## 重置安装
如需重新安装系统，可执行以下操作：
1. 删除 `config/database.php` 文件
2. 访问 `http://your-domain.com/install.php` 重新开始安装流程

## 安全建议
1. 安装完成后立即修改默认管理员密码
2. 定期备份数据库
3. 确保 `uploads/` 目录权限设置正确
4. 保持系统更新到最新版本