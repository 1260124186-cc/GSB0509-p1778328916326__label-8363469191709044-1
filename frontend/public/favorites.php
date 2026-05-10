<?php
require_once __DIR__ . '/functions.php';

$userId = getLoggedInUserId();

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {
    if ($_POST['action'] === 'remove_favorite') {
        $favPostId = (int) ($_POST['post_id'] ?? 0);
        if ($favPostId > 0 && $userId > 0) {
            removeFavorite($favPostId);
        }
        header('Location: /favorites.php' . (isset($_GET['page']) ? '?page=' . (int) $_GET['page'] : ''));
        exit;
    } elseif ($_POST['action'] === 'logout') {
        frontendLogout();
        header('Location: /');
        exit;
    }
}

$page = isset($_GET['page']) ? (int) $_GET['page'] : 1;
$favorites = $userId > 0 ? getFavoritePosts($page, 5) : ['items' => [], 'total' => 0, 'page' => 1, 'perPage' => 5, 'totalPages' => 0];
$categories = $userId > 0 ? getFavoriteCategories($userId) : [];
$latestPosts = getLatestPosts(5);
$currentPath = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
$isHome = $currentPath === '/' || $currentPath === '/index.php';
$isAbout = $currentPath === '/about.php';
$isFavorites = true;
$navBaseClass = 'pb-1 border-b-2 border-transparent hover:border-white/70 transition-colors';
$navActiveClass = 'pb-1 border-b-2 border-white/90';
?>
<!DOCTYPE html>
<html lang="zh-CN">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>我的收藏 - PHP-Blog</title>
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
    <header class="gradient-bg text-white shadow-lg">
        <div class="max-w-6xl mx-auto px-4 py-6">
            <div class="flex items-center justify-between">
                <a href="/" class="text-2xl font-bold">
                    <span class="text-white/90">PHP</span>-Blog
                </a>
                <nav class="hidden md:flex items-center space-x-6">
                    <a href="/" class="<?php echo $isHome ? $navActiveClass : $navBaseClass; ?>">首页</a>
                    <a href="/about.php" class="<?php echo $isAbout ? $navActiveClass : $navBaseClass; ?>">关于我</a>
                    <a href="/favorites.php" class="<?php echo $isFavorites ? $navActiveClass : $navBaseClass; ?>">我的收藏</a>
                    <a href="http://localhost:8000/admin" target="_blank" class="<?php echo $navBaseClass; ?>">
                        后台管理
                    </a>
                </nav>
                <button class="md:hidden" onclick="document.getElementById('mobileMenu').classList.toggle('hidden')">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M4 6h16M4 12h16M4 18h16" />
                    </svg>
                </button>
            </div>
            <div id="mobileMenu" class="hidden md:hidden mt-4 pb-4 border-t border-white/20 pt-4">
                <a href="/" class="block py-2">首页</a>
                <a href="/about.php" class="block py-2">关于我</a>
                <a href="/favorites.php" class="block py-2 font-semibold underline">我的收藏</a>
                <a href="http://localhost:8000/admin" target="_blank" class="block py-2">后台管理</a>
            </div>
        </div>
    </header>

    <div class="gradient-bg pb-12">
        <div class="max-w-2xl mx-auto px-4 text-center">
            <h1 class="text-3xl font-bold mb-2">我的收藏</h1>
            <?php if ($userId > 0): ?>
                <p class="text-white/80">共收藏了 <?php echo $favorites['total']; ?> 篇文章</p>
            <?php endif; ?>
        </div>
    </div>

    <main class="max-w-6xl mx-auto px-4 py-12 flex-grow w-full">
        <?php if ($userId === 0): ?>
            <div class="bg-white rounded-2xl shadow-sm p-12 text-center max-w-2xl mx-auto">
                <svg class="w-16 h-16 mx-auto text-gray-300 mb-4" fill="none" stroke="currentColor"
                    viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z" />
                </svg>
                <p class="text-gray-500 text-lg mb-2">请先登录查看收藏</p>
                <p class="text-gray-400 text-sm mb-6">登录后即可收藏文章并查看收藏列表</p>
                <a href="/login.php?redirect=/favorites.php"
                    class="inline-block px-6 py-2.5 bg-blue-600 hover:bg-blue-700 text-white rounded-lg font-medium transition-colors">
                    前往登录
                </a>
            </div>
        <?php else: ?>
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
                <div class="lg:col-span-2 space-y-8">
                    <?php if (empty($favorites['items'])): ?>
                        <div class="bg-white rounded-2xl shadow-sm p-12 text-center">
                            <svg class="w-16 h-16 mx-auto text-gray-300 mb-4" fill="none" stroke="currentColor"
                                viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z" />
                            </svg>
                            <p class="text-gray-500 text-lg mb-2">暂无收藏文章</p>
                            <p class="text-gray-400 text-sm">阅读文章时点击「收藏文章」即可添加到收藏列表</p>
                            <a href="/" class="inline-block mt-4 text-blue-600 hover:text-blue-700 font-medium">← 返回首页浏览文章</a>
                        </div>
                    <?php else: ?>
                        <?php foreach ($favorites['items'] as $item): ?>
                            <article class="bg-white rounded-2xl shadow-sm overflow-hidden card-hover">
                                <div class="p-6 md:p-8">
                                    <?php if ($item['category_name']): ?>
                                        <a href="/category.php?id=<?php echo $item['category_id']; ?>"
                                            class="inline-block px-3 py-1 bg-blue-100 text-blue-700 text-sm font-medium rounded-full mb-4 hover:bg-blue-200 transition-colors">
                                            <?php echo e($item['category_name']); ?>
                                        </a>
                                    <?php endif; ?>

                                    <h2 class="text-xl md:text-2xl font-bold text-gray-800 mb-3 serif">
                                        <a href="/article.php?id=<?php echo $item['id']; ?>"
                                            class="hover:text-blue-600 transition-colors">
                                            <?php echo e($item['title']); ?>
                                        </a>
                                    </h2>

                                    <p class="text-gray-600 mb-4 line-clamp-3">
                                        <?php echo e($item['excerpt'] ?? ''); ?>
                                    </p>

                                    <div class="flex items-center justify-between text-sm text-gray-500">
                                        <div class="flex items-center space-x-4">
                                            <span class="flex items-center">
                                                <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                        d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                                                </svg>
                                                <?php echo e($item['author_name']); ?>
                                            </span>
                                            <span class="flex items-center">
                                                <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                        d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z" />
                                                </svg>
                                                收藏于 <?php echo formatDate($item['favorited_at']); ?>
                                            </span>
                                        </div>
                                        <div class="flex items-center space-x-3">
                                            <form method="POST" action="/favorites.php" class="inline">
                                                <input type="hidden" name="action" value="remove_favorite">
                                                <input type="hidden" name="post_id" value="<?php echo $item['id']; ?>">
                                                <button type="submit"
                                                    class="text-red-500 hover:text-red-700 font-medium text-sm transition-colors cursor-pointer">
                                                    取消收藏
                                                </button>
                                            </form>
                                            <a href="/article.php?id=<?php echo $item['id']; ?>"
                                                class="text-blue-600 hover:text-blue-700 font-medium">
                                                阅读全文 →
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </article>
                        <?php endforeach; ?>

                        <?php if ($favorites['totalPages'] > 1): ?>
                            <div class="flex justify-center space-x-4 pt-8">
                                <?php if ($favorites['page'] > 1): ?>
                                    <a href="?page=<?php echo $favorites['page'] - 1; ?>"
                                        class="px-6 py-2 bg-white rounded-lg shadow-sm hover:shadow-md transition-shadow text-gray-700">
                                        ← 上一页
                                    </a>
                                <?php endif; ?>
                                <span class="px-4 py-2 text-gray-500">
                                    第 <?php echo $favorites['page']; ?> / <?php echo $favorites['totalPages']; ?> 页
                                </span>
                                <?php if ($favorites['page'] < $favorites['totalPages']): ?>
                                    <a href="?page=<?php echo $favorites['page'] + 1; ?>"
                                        class="px-6 py-2 bg-white rounded-lg shadow-sm hover:shadow-md transition-shadow text-gray-700">
                                        下一页 →
                                    </a>
                                <?php endif; ?>
                            </div>
                        <?php endif; ?>
                    <?php endif; ?>
                </div>

                <aside class="space-y-8">
                    <div class="bg-white rounded-2xl shadow-sm p-6">
                        <h3 class="text-lg font-bold text-gray-800 mb-4 flex items-center">
                            <svg class="w-5 h-5 mr-2 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                            </svg>
                            关于我
                        </h3>
                        <div class="text-center mb-4">
                            <div
                                class="w-20 h-20 bg-gradient-to-br from-blue-400 to-purple-500 rounded-full mx-auto flex items-center justify-center text-white text-2xl font-bold">
                                P
                            </div>
                        </div>
                        <p class="text-gray-600 text-sm text-center mb-4">欢迎来到我的博客！</p>
                        <a href="/about.php"
                            class="block text-center text-blue-600 hover:text-blue-700 text-sm font-medium">了解更多 →</a>
                    </div>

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

                    <div class="bg-white rounded-2xl shadow-sm p-6">
                        <h3 class="text-lg font-bold text-gray-800 mb-4 flex items-center">
                            <svg class="w-5 h-5 mr-2 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z" />
                            </svg>
                            收藏分类
                        </h3>
                        <div class="flex flex-wrap gap-2">
                            <?php foreach ($categories as $category): ?>
                                <a href="/category.php?id=<?php echo $category['id']; ?>"
                                    class="px-3 py-1 bg-gray-100 hover:bg-blue-100 text-gray-700 hover:text-blue-700 rounded-full text-sm transition-colors">
                                    <?php echo e($category['name']); ?> (<?php echo $category['post_count']; ?>)
                                </a>
                            <?php endforeach; ?>
                        </div>
                    </div>
                </aside>
            </div>
        <?php endif; ?>
    </main>

    <footer class="bg-gray-800 text-gray-400 py-8">
        <div class="max-w-6xl mx-auto px-4 text-center">
            <p>© <?php echo date('Y'); ?> PHP-Blog. 基于 PHP + MySQL 构建</p>
        </div>
    </footer>
</body>

</html>
