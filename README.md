# PHP-Blog 个人博客系统

一个轻量级、易于部署和管理的个人博客系统，专为个人用户、开发者或小型团队设计。

## 🛠 技术栈

- **Frontend**: PHP 8.1 + Tailwind CSS
- **Backend**: PHP 8.1 (原生 MVC 架构)
- **Database**: MySQL 8.0
- **Web Server**: Nginx
- **容器化**: Docker + Docker Compose

## 🚀 快速启动 (Docker)

### 前置要求
- Docker Desktop 已安装并运行

### 启动步骤

1. 确保 Docker Desktop 已运行

2. 在项目根目录执行：
   ```bash
   docker compose up --build
   ```

3. 等待所有容器启动完成（约 30-60 秒）...

## 🔗 服务地址 (Services)

- **前台博客**: http://localhost:3000
- **后台管理**: http://localhost:8000/admin
- **数据库**: localhost:3306 (user: root / pass: root123)

## 🧪 测试账号

- **用户名**: admin
- **密码**: admin123

## 📸 功能介绍

### 前台功能
- ✅ 文章列表（分页显示）
- ✅ 文章详情页
- ✅ 文章分类浏览
- ✅ 关键词搜索
- ✅ 评论系统
- ✅ 关于我页面
- ✅ 响应式设计

### 后台功能
- ✅ 管理员登录认证
- ✅ 仪表盘（数据统计）
- ✅ 文章管理 (CRUD + 批量删除 + 分页)
- ✅ 分类管理 (CRUD + 分页)
- ✅ 评论管理（审核/删除）
- ✅ 用户管理 (CRUD + 分页)
- ✅ 所见即所得编辑器（TinyMCE）
- ✅ 标签管理与展示

## 🛠 技术亮点

- ✅ 100% Docker 容器化
- ✅ 一键启动，零依赖
- ✅ 响应式设计，移动端适配
- ✅ 完整的错误处理和日志系统
- ✅ 数据持久化存储
- ✅ 使用 PDO 预处理语句防止 SQL 注入
- ✅ 密码使用 password_hash 加密
- ✅ 初始化演示数据，拒绝空库交付
- ✅ 分页默认 8 条/页
- ✅ 管理员角色不可降级
- ✅ 分类删除自动清空文章归属
- ✅ 中文校验提示与自动消失 Toast

## 📦 项目结构

```
cms-blog/
├── docker-compose.yml      # Docker 编排文件
├── README.md               # 项目说明
├── .gitignore              # Git 忽略配置
├── .dockerignore           # Docker 忽略配置
├── database/
│   └── init.sql            # 数据库初始化脚本
├── frontend/               # 前台展示
│   ├── Dockerfile
│   ├── nginx.conf
│   └── public/
│       ├── index.php       # 首页
│       ├── article.php     # 文章详情
│       ├── category.php    # 分类页
│       ├── search.php      # 搜索页
│       └── about.php       # 关于页
└── backend/                # 后台管理
    ├── Dockerfile
    ├── nginx.conf
    ├── config/
    ├── public/
    └── app/
        ├── Core/           # 核心框架
        ├── Controllers/    # 控制器
        ├── Models/         # 模型
        └── Views/          # 视图
```

## 🐛 常见问题

### Q: 容器启动失败？
A: 确保 Docker Desktop 正常运行，端口 3000、8000、3306 未被占用

### Q: 数据库连接失败？
A: 等待数据库容器完全启动（约 10-30 秒）

### Q: 前端无法访问后端？
A: 检查 docker-compose.yml 中的网络配置

### Q: 如何重置数据库？
A: 执行以下命令：
```bash
docker compose down -v
docker compose up --build
```

## 📚 项目文档

更多详细文档请查阅 `docs/` 目录：

- [项目开发手册](docs/walkthrough.md): 功能概览与实现细节
- [开发任务清单](docs/task.md): 开发过程中的任务追踪
- [实现计划](docs/implementation_plan.md): 技术架构与实现规划
