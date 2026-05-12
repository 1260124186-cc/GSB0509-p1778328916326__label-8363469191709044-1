<?php
/**
 * 关于我页面
 */
require_once __DIR__ . '/functions.php';
$categories = getCategories();
$currentPath = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
$isHome = $currentPath === '/' || $currentPath === '/index.php';
$isAbout = $currentPath === '/about.php';
$isFavorites = $currentPath === '/favorites.php';
$isLoggedIn = isLoggedIn();
$currentUser = getCurrentUser();
$navBaseClass = 'pb-1 border-b-2 border-transparent hover:border-white/70 transition-colors';
$navActiveClass = 'pb-1 border-b-2 border-white/90';
?>
<!DOCTYPE html>
<html lang="zh-CN">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>关于我 - PHP-Blog</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Inter', sans-serif;
        }

        .gradient-bg {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        }
    </style>
</head>

<body class="bg-gray-50 min-h-screen flex flex-col">
    <header class="gradient-bg text-white shadow-lg">
        <div class="max-w-6xl mx-auto px-4 py-6">
            <div class="flex items-center justify-between">
                <a href="/" class="text-2xl font-bold">
                    <span class="text-white/90">PHP</span>-Blog
                </a>
                <nav class="hidden md:flex items-center space-x-6">
                    <a href="/" class="<?php echo $isHome ? $navActiveClass : $navBaseClass; ?>">首页</a>
                    <?php if ($isLoggedIn): ?>
                        <a href="/favorites.php" class="<?php echo $isFavorites ? $navActiveClass : $navBaseClass; ?>">我的收藏</a>
                    <?php endif; ?>
                    <a href="/about.php" class="<?php echo $isAbout ? $navActiveClass : $navBaseClass; ?>">关于我</a>
                    <a href="http://localhost:8000/admin" target="_blank" class="<?php echo $navBaseClass; ?>">
                        后台管理
                    </a>
                    <?php if ($isLoggedIn): ?>
                        <div class="flex items-center space-x-2 border-l border-white/30 pl-6">
                            <span class="text-sm">欢迎，<?php echo e($currentUser['username']); ?></span>
                            <a href="/login.php?logout=1"
                                class="text-sm px-3 py-1 bg-white/20 hover:bg-white/30 rounded transition-colors">
                                退出
                            </a>
                        </div>
                    <?php else: ?>
                        <a href="/login.php"
                            class="text-sm px-4 py-1.5 bg-white/20 hover:bg-white/30 rounded transition-colors">
                            登录 / 注册
                        </a>
                    <?php endif; ?>
                </nav>
                <button class="md:hidden" onclick="document.getElementById('mobileMenu').classList.toggle('hidden')">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M4 6h16M4 12h16M4 18h16" />
                    </svg>
                </button>
            </div>
            <div id="mobileMenu" class="hidden md:hidden mt-4 pb-4 border-t border-white/20 pt-4">
                <a href="/" class="block py-2 <?php echo $isHome ? 'font-semibold underline' : ''; ?>">首页</a>
                <?php if ($isLoggedIn): ?>
                    <a href="/favorites.php" class="block py-2 <?php echo $isFavorites ? 'font-semibold underline' : ''; ?>">我的收藏</a>
                <?php endif; ?>
                <a href="/about.php" class="block py-2 <?php echo $isAbout ? 'font-semibold underline' : ''; ?>">关于我</a>
                <a href="http://localhost:8000/admin" target="_blank" class="block py-2">后台管理</a>
                <div class="mt-4 pt-4 border-t border-white/20">
                    <?php if ($isLoggedIn): ?>
                        <p class="text-sm mb-2">欢迎，<?php echo e($currentUser['username']); ?></p>
                        <a href="/login.php?logout=1"
                            class="inline-block text-sm px-3 py-1 bg-white/20 hover:bg-white/30 rounded transition-colors">
                            退出登录
                        </a>
                    <?php else: ?>
                        <a href="/login.php"
                            class="inline-block text-sm px-4 py-1.5 bg-white/20 hover:bg-white/30 rounded transition-colors">
                            登录 / 注册
                        </a>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </header>

    <main class="max-w-4xl mx-auto px-4 py-12 flex-grow w-full">
        <div class="bg-white rounded-2xl shadow-sm p-8 md:p-12">
            <!-- 头像和名称 -->
            <div class="text-center mb-8">
                <div
                    class="w-32 h-32 bg-gradient-to-br from-blue-400 to-purple-500 rounded-full mx-auto flex items-center justify-center text-white text-4xl font-bold mb-4">
                    P
                </div>
                <h1 class="text-3xl font-bold text-gray-800 mb-2">PHP-Blog 博主</h1>
                <p class="text-gray-500">一个热爱技术和分享的开发者</p>
            </div>

            <!-- 简介 -->
            <div class="prose max-w-none">
                <h2 class="text-xl font-bold text-gray-800 mb-4">👋 你好！</h2>
                <p class="text-gray-600 mb-6">
                    欢迎来到我的博客！这是一个基于 PHP + MySQL 构建的个人博客系统。
                    在这里，我会分享我的技术学习笔记、项目实战经验，以及一些生活随想。
                </p>

                <h2 class="text-xl font-bold text-gray-800 mb-4">🛠️ 技术栈</h2>
                <div class="flex flex-wrap gap-2 mb-6">
                    <span class="px-3 py-1 bg-blue-100 text-blue-700 rounded-full text-sm">PHP</span>
                    <span class="px-3 py-1 bg-orange-100 text-orange-700 rounded-full text-sm">MySQL</span>
                    <span class="px-3 py-1 bg-green-100 text-green-700 rounded-full text-sm">Nginx</span>
                    <span class="px-3 py-1 bg-purple-100 text-purple-700 rounded-full text-sm">Docker</span>
                    <span class="px-3 py-1 bg-cyan-100 text-cyan-700 rounded-full text-sm">Tailwind CSS</span>
                </div>

                <h2 class="text-xl font-bold text-gray-800 mb-4">📫 联系我</h2>
                <p class="text-gray-600 mb-6">
                    如果你有任何问题或建议，欢迎通过以下方式联系我：
                </p>
                <ul class="text-gray-600 space-y-2 mb-6">
                    <li>📧 Email: admin@phpblog.com</li>
                    <li>🐙 GitHub: github.com/phpblog</li>
                </ul>

                <h2 class="text-xl font-bold text-gray-800 mb-4">📂 文章分类</h2>
                <div class="flex flex-wrap gap-2">
                    <?php foreach ($categories as $category): ?>
                        <a href="/category.php?id=<?php echo $category['id']; ?>"
                            class="px-3 py-1 bg-gray-100 hover:bg-blue-100 text-gray-700 hover:text-blue-700 rounded-full text-sm transition-colors">
                            <?php echo e($category['name']); ?> (
                            <?php echo $category['post_count']; ?>)
                        </a>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    </main>

    <footer class="bg-gray-800 text-gray-400 py-8 text-center">
        <p>©
            <?php echo date('Y'); ?> PHP-Blog. 基于 PHP + MySQL 构建
        </p>
    </footer>
</body>

</html>
