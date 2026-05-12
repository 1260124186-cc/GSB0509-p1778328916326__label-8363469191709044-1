<?php
/**
 * 分类页面
 */

require_once __DIR__ . '/functions.php';

$id = isset($_GET['id']) ? (int) $_GET['id'] : 0;
$category = getCategory($id);

if (!$category) {
    header('Location: /');
    exit;
}

$page = isset($_GET['page']) ? (int) $_GET['page'] : 1;
$posts = getPostsByCategory($id, $page, 5);
$categories = getCategories();
$latestPosts = getLatestPosts(5);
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
    <title>
        <?php echo e($category['name']); ?> - PHP-Blog
    </title>
    <meta name="description" content="浏览 <?php echo e($category['name']); ?> 分类下的所有文章">
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Noto+Serif+SC:wght@400;600;700&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Inter', system-ui, -apple-system, sans-serif;
        }

        .serif {
            font-family: 'Noto Serif SC', serif;
        }

        .gradient-bg {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        }

        .card-hover {
            transition: all 0.3s ease;
        }

        .card-hover:hover {
            transform: translateY(-4px);
            box-shadow: 0 12px 40px rgba(0, 0, 0, 0.12);
        }
    </style>
</head>

<body class="bg-gray-50 min-h-screen flex flex-col">
    <!-- 导航栏 -->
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

    <!-- 搜索栏 -->
    <div class="gradient-bg pb-12">
        <div class="max-w-2xl mx-auto px-4 text-center">
            <form action="/search.php" method="GET" class="relative">
                <input type="hidden" name="category_id" value="<?php echo $category['id']; ?>">
                <input type="text" name="q" placeholder="在当前分类中搜索..."
                    class="w-full px-6 py-4 rounded-full text-gray-800 shadow-lg focus:outline-none focus:ring-4 focus:ring-white/30">
                <button type="submit"
                    class="absolute right-4 top-1/2 -translate-y-1/2 text-gray-400 hover:text-gray-600">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                    </svg>
                </button>
            </form>
        </div>
    </div>

    <!-- 主内容区 -->
    <main class="max-w-6xl mx-auto px-4 py-12 flex-grow w-full">
        <div class="mb-8 flex flex-wrap items-center gap-3">
            <span class="inline-flex items-center px-3 py-1 bg-blue-100 text-blue-700 rounded-full text-sm font-medium">
                分类：<?php echo e($category['name']); ?>
            </span>
            <span class="text-sm text-gray-500">共 <?php echo $posts['total']; ?> 篇文章</span>
        </div>
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            <!-- 文章列表 -->
            <div class="lg:col-span-2 space-y-8">
                <?php if (empty($posts['items'])): ?>
                    <div class="bg-white rounded-2xl shadow-sm p-12 text-center">
                        <svg class="w-16 h-16 mx-auto text-gray-300 mb-4" fill="none" stroke="currentColor"
                            viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                        </svg>
                        <p class="text-gray-500 text-lg">该分类下暂无文章</p>
                        <a href="/" class="inline-block mt-4 text-blue-600 hover:text-blue-700">← 返回首页</a>
                    </div>
                <?php else: ?>
                    <?php foreach ($posts['items'] as $post): ?>
                        <article class="bg-white rounded-2xl shadow-sm overflow-hidden card-hover">
                            <div class="p-6 md:p-8">
                                <span
                                    class="inline-block px-3 py-1 bg-blue-100 text-blue-700 text-sm font-medium rounded-full mb-4">
                                    <?php echo e($post['category_name']); ?>
                                </span>

                                <h2 class="text-xl md:text-2xl font-bold text-gray-800 mb-3 serif">
                                    <a href="/article.php?id=<?php echo $post['id']; ?>"
                                        class="hover:text-blue-600 transition-colors">
                                        <?php echo e($post['title']); ?>
                                    </a>
                                </h2>

                                <p class="text-gray-600 mb-4 line-clamp-3">
                                    <?php echo e($post['excerpt'] ?? ''); ?>
                                </p>

                                <div class="flex items-center justify-between text-sm text-gray-500">
                                    <div class="flex items-center space-x-4">
                                        <span class="flex items-center">
                                            <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                                            </svg>
                                            <?php echo e($post['author_name']); ?>
                                        </span>
                                        <span class="flex items-center">
                                            <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                            </svg>
                                            <?php echo formatDate($post['created_at']); ?>
                                        </span>
                                    </div>
                                    <a href="/article.php?id=<?php echo $post['id']; ?>"
                                        class="text-blue-600 hover:text-blue-700 font-medium">
                                        阅读全文 →
                                    </a>
                                </div>
                            </div>
                        </article>
                    <?php endforeach; ?>

                    <!-- 分页 -->
                    <?php if ($posts['totalPages'] > 1): ?>
                        <div class="flex justify-center space-x-4 pt-8">
                            <?php if ($posts['page'] > 1): ?>
                                <a href="?id=<?php echo $id; ?>&page=<?php echo $posts['page'] - 1; ?>"
                                    class="px-6 py-2 bg-white rounded-lg shadow-sm hover:shadow-md transition-shadow text-gray-700">
                                    ← 上一页
                                </a>
                            <?php endif; ?>
                            <span class="px-4 py-2 text-gray-500">
                                第
                                <?php echo $posts['page']; ?> /
                                <?php echo $posts['totalPages']; ?> 页
                            </span>
                            <?php if ($posts['page'] < $posts['totalPages']): ?>
                                <a href="?id=<?php echo $id; ?>&page=<?php echo $posts['page'] + 1; ?>"
                                    class="px-6 py-2 bg-white rounded-lg shadow-sm hover:shadow-md transition-shadow text-gray-700">
                                    下一页 →
                                </a>
                            <?php endif; ?>
                        </div>
                    <?php endif; ?>
                <?php endif; ?>
            </div>

            <!-- 侧边栏 -->
            <aside class="space-y-8">
                <!-- 所有分类 -->
                <div class="bg-white rounded-2xl shadow-sm p-6">
                    <h3 class="text-lg font-bold text-gray-800 mb-4 flex items-center">
                        <svg class="w-5 h-5 mr-2 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z" />
                        </svg>
                        所有分类
                    </h3>
                    <div class="flex flex-wrap gap-2">
                        <?php foreach ($categories as $cat): ?>
                            <a href="/category.php?id=<?php echo $cat['id']; ?>"
                                class="px-3 py-1 rounded-full text-sm transition-colors <?php echo $cat['id'] == $id ? 'bg-blue-600 text-white' : 'bg-gray-100 text-gray-700 hover:bg-blue-100 hover:text-blue-700'; ?>">
                                <?php echo e($cat['name']); ?> (
                                <?php echo $cat['post_count']; ?>)
                            </a>
                        <?php endforeach; ?>
                    </div>
                </div>

                <!-- 最新文章 -->
                <div class="bg-white rounded-2xl shadow-sm p-6">
                    <h3 class="text-lg font-bold text-gray-800 mb-4 flex items-center">
                        <svg class="w-5 h-5 mr-2 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                        最新文章
                    </h3>
                    <ul class="space-y-3">
                        <?php foreach ($latestPosts as $latestPost): ?>
                            <li>
                                <a href="/article.php?id=<?php echo $latestPost['id']; ?>"
                                    class="text-gray-700 hover:text-blue-600 text-sm line-clamp-2 transition-colors">
                                    <?php echo e($latestPost['title']); ?>
                                </a>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            </aside>
        </div>
    </main>

    <!-- 页脚 -->
    <footer class="bg-gray-800 text-gray-400 py-8">
        <div class="max-w-6xl mx-auto px-4 text-center">
            <p>©
                <?php echo date('Y'); ?> PHP-Blog. 基于 PHP + MySQL 构建
            </p>
        </div>
    </footer>
</body>

</html>
