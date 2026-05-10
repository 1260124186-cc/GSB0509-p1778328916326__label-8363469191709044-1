-- ============================================
-- PHP-Blog 数据库初始化脚本
-- 创建表结构和初始化演示数据
-- ============================================

-- 创建数据库
CREATE DATABASE IF NOT EXISTS phpblog CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE phpblog;
SET NAMES utf8mb4;
SET character_set_client = utf8mb4;
SET character_set_connection = utf8mb4;
SET collation_connection = utf8mb4_unicode_ci;

-- ============================================
-- 用户表
-- ============================================
CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    email VARCHAR(100) NOT NULL,
    role ENUM('admin', 'user') DEFAULT 'user',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_username (username)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================
-- 分类表
-- ============================================
CREATE TABLE IF NOT EXISTS categories (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(50) NOT NULL UNIQUE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_name (name)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================
-- 文章表
-- ============================================
CREATE TABLE IF NOT EXISTS posts (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    category_id INT,
    title VARCHAR(200) NOT NULL,
    content LONGTEXT NOT NULL,
    excerpt VARCHAR(500),
    tags VARCHAR(255),
    status ENUM('published', 'draft') DEFAULT 'draft',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (category_id) REFERENCES categories(id) ON DELETE SET NULL,
    INDEX idx_status (status),
    INDEX idx_created_at (created_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================
-- 评论表
-- ============================================
CREATE TABLE IF NOT EXISTS comments (
    id INT AUTO_INCREMENT PRIMARY KEY,
    post_id INT NOT NULL,
    author_name VARCHAR(50) NOT NULL,
    author_email VARCHAR(100) NOT NULL,
    content TEXT NOT NULL,
    status ENUM('approved', 'pending') DEFAULT 'pending',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (post_id) REFERENCES posts(id) ON DELETE CASCADE,
    INDEX idx_status (status),
    INDEX idx_post_id (post_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================
-- 初始化管理员账号
-- 密码: admin123 (使用 password_hash 加密)
-- ============================================
INSERT INTO users (username, password, email, role) VALUES
('admin', '$2y$10$QDJKZyoR8fConXTvKRbS/uadQoDfEN6ZFxgqMWQLQwNVpwRrNWiUe', 'admin@phpblog.com', 'admin');

-- ============================================
-- 初始化分类
-- ============================================
INSERT INTO categories (name) VALUES
('技术分享'),
('生活随笔'),
('学习笔记'),
('项目实战'),
('工具推荐');

-- ============================================
-- 初始化文章
-- ============================================
INSERT INTO posts (user_id, category_id, title, content, excerpt, status) VALUES
(1, 1, '欢迎使用 PHP-Blog 博客系统',
'<h2>🎉 欢迎来到 PHP-Blog</h2>
<p>这是一个轻量级、易于部署和管理的个人博客系统，专为个人用户、开发者或小型团队设计。</p>

<h3>✨ 主要特性</h3>
<ul>
<li>📝 简洁的文章编辑器，支持富文本编辑</li>
<li>📂 灵活的分类管理系统</li>
<li>💬 完善的评论系统，支持审核功能</li>
<li>🔐 安全的管理后台，基于 Session 认证</li>
<li>📱 响应式设计，完美适配移动端</li>
<li>🐳 Docker 容器化部署，一键启动</li>
</ul>

<h3>🚀 快速开始</h3>
<p>只需运行 <code>docker compose up</code> 即可启动整个系统！</p>

<h3>💡 技术栈</h3>
<ul>
<li>后端：PHP 7.4+ (原生 MVC 架构)</li>
<li>数据库：MySQL 8.0</li>
<li>前端：HTML5 + Tailwind CSS + JavaScript</li>
<li>Web 服务器：Nginx</li>
</ul>',
'这是一个轻量级、易于部署和管理的个人博客系统，专为个人用户、开发者或小型团队设计。',
'published'),

(1, 1, 'PHP 开发最佳实践指南',
'<h2>📚 PHP 开发最佳实践</h2>

<h3>1. 代码规范</h3>
<p>遵循 PSR-12 编码标准，保持代码风格统一。使用有意义的变量名和函数名，让代码自文档化。</p>

<h3>2. 安全性</h3>
<ul>
<li>使用预处理语句防止 SQL 注入</li>
<li>对用户输入进行严格验证和过滤</li>
<li>使用 password_hash() 进行密码加密</li>
<li>启用 HTTPS 传输加密</li>
</ul>

<h3>3. 性能优化</h3>
<ul>
<li>使用 OPcache 缓存编译后的 PHP 代码</li>
<li>合理使用数据库索引</li>
<li>避免 N+1 查询问题</li>
<li>使用 Redis 缓存热点数据</li>
</ul>

<h3>4. 错误处理</h3>
<p>使用 try-catch 捕获异常，记录错误日志，向用户展示友好的错误提示。</p>',
'遵循 PSR-12 编码标准，保持代码风格统一。使用预处理语句防止 SQL 注入，对用户输入进行严格验证。',
'published'),

(1, 2, '关于写博客这件小事',
'<h2>✍️ 为什么要写博客</h2>

<p>写博客是一种很好的学习和总结方式。通过将学到的知识整理成文章，不仅能加深理解，还能帮助到其他人。</p>

<h3>写博客的好处</h3>
<ol>
<li><strong>加深理解</strong> - 费曼学习法告诉我们，能够清晰地向别人解释一个概念，才算真正理解了它</li>
<li><strong>建立个人品牌</strong> - 技术博客是展示自己能力的最佳窗口</li>
<li><strong>帮助他人</strong> - 你的经验分享可能会帮到很多人</li>
<li><strong>记录成长</strong> - 回顾过去的文章，见证自己的进步</li>
</ol>

<h3>如何坚持写博客</h3>
<ul>
<li>不要追求完美，先完成再完善</li>
<li>保持固定的写作频率，形成习惯</li>
<li>从小主题开始，逐渐挑战更复杂的话题</li>
<li>与读者互动，获取反馈和动力</li>
</ul>',
'写博客是一种很好的学习和总结方式。通过将学到的知识整理成文章，不仅能加深理解，还能帮助到其他人。',
'published'),

(1, 3, 'MySQL 性能优化学习笔记',
'<h2>📊 MySQL 性能优化</h2>

<h3>索引优化</h3>
<p>索引是提升查询性能的关键。但过多的索引会影响写入性能，需要权衡取舍。</p>

<pre><code>-- 创建复合索引
CREATE INDEX idx_status_created ON posts(status, created_at);

-- 使用 EXPLAIN 分析查询
EXPLAIN SELECT * FROM posts WHERE status = ''published'' ORDER BY created_at DESC;
</code></pre>

<h3>查询优化</h3>
<ul>
<li>避免 SELECT *，只查询需要的字段</li>
<li>使用 LIMIT 限制返回记录数</li>
<li>避免在 WHERE 子句中使用函数</li>
<li>合理使用 JOIN，避免笛卡尔积</li>
</ul>

<h3>配置优化</h3>
<p>根据服务器资源调整 MySQL 配置参数：</p>
<ul>
<li>innodb_buffer_pool_size - 缓冲池大小</li>
<li>max_connections - 最大连接数</li>
<li>query_cache_size - 查询缓存大小</li>
</ul>',
'索引是提升查询性能的关键。但过多的索引会影响写入性能，需要权衡取舍。',
'published'),

(1, 4, 'Docker 容器化部署实战',
'<h2>🐳 Docker 容器化部署</h2>

<h3>为什么使用 Docker</h3>
<p>Docker 可以将应用及其依赖打包成一个容器，实现一次构建、到处运行。</p>

<h3>Docker Compose 编排</h3>
<p>使用 docker-compose.yml 可以定义多个服务的编排：</p>

<pre><code>version: ''3.8''
services:
  web:
    build: ./frontend
    ports:
      - "3000:80"
  api:
    build: ./backend
    ports:
      - "8000:80"
  db:
    image: mysql:8.0
    volumes:
      - mysql_data:/var/lib/mysql
</code></pre>

<h3>最佳实践</h3>
<ul>
<li>使用多阶段构建减小镜像体积</li>
<li>避免以 root 用户运行容器</li>
<li>使用 .dockerignore 排除不需要的文件</li>
<li>将配置文件外置，通过环境变量注入</li>
</ul>',
'Docker 可以将应用及其依赖打包成一个容器，实现一次构建、到处运行。',
'published');

-- ============================================
-- 初始化评论
-- ============================================
INSERT INTO comments (post_id, author_name, author_email, content, status) VALUES
(1, '张三', 'zhangsan@example.com', '这个博客系统很不错，界面很漂亮！', 'approved'),
(1, '李四', 'lisi@example.com', '感谢分享，部署很方便！', 'approved'),
(2, '王五', 'wangwu@example.com', '干货满满，收藏了！', 'approved'),
(3, '赵六', 'zhaoliu@example.com', '写得太好了，受益匪浅。', 'approved'),
(4, '小明', 'xiaoming@example.com', 'MySQL 优化确实很重要，学到了！', 'approved'),
(5, '小红', 'xiaohong@example.com', 'Docker 部署确实方便，一键启动真的很爽！', 'pending');

-- ============================================
-- 收藏表
-- ============================================
CREATE TABLE IF NOT EXISTS favorites (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    post_id INT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    UNIQUE KEY unique_user_post (user_id, post_id),
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (post_id) REFERENCES posts(id) ON DELETE CASCADE,
    INDEX idx_user_id (user_id),
    INDEX idx_post_id (post_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
