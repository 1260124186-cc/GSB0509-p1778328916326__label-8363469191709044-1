<?php
/**
 * 我的收藏页面
 */

require_once __DIR__ . '/functions.php';

// 检查用户是否登录
if (!isUserLoggedIn()) {
    header('Location: /login.php?redirect=' . urlencode($_SERVER['REQUEST_URI']));
    exit;
}

$userId = getCurrentUserId();
$page = isset($_GET['page']) ? (int) $_GET['page'] : 1;
$favorites = getUserFavorites($userId, $page, 5);

$currentPath = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
$isHome = $currentPath === '/' || $currentPath === '/index.php';
$isAbout = $currentPath === '/about.php';
$isFavorites = true;
$isLoggedIn = true;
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
                    <a href="/about.php" class="<?php echo $isAbout ? $navActiveClass : $navBaseClass; ?>">关于我</a>
                    <?php if ($isLoggedIn): ?>
                        <a href="/my-favorites.php" class="<?php echo $isFavorites ? $navActiveClass : $navBaseClass; ?>">我的收藏</a>
                        <a href="/login.php?action=logout" class="<?php echo $navBaseClass; ?>">退出 (<?php echo e(getCurrentUsername()); ?>)</a>
                    <?php else: ?>
                        <a href="/login.php?redirect=<?php echo urlencode($_SERVER['REQUEST_URI']); ?>" class="<?php echo $navBaseClass; ?>">登录</a>
                    <?php endif; ?>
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
                <a href="/" class="block py-2 <?php echo $isHome ? 'font-semibold underline' : ''; ?>">首页</a>
                <a href="/about.php" class="block py-2 <?php echo $isAbout ? 'font-semibold underline' : ''; ?>">关于我</a>
                <?php if ($isLoggedIn): ?>
                    <a href="/my-favorites.php" class="block py-2 <?php echo $isFavorites ? 'font-semibold underline' : ''; ?>">我的收藏</a>
                    <a href="/login.php?action=logout" class="block py-2">退出 (<?php echo e(getCurrentUsername()); ?>)</a>
                <?php else: ?>
                    <a href="/login.php?redirect=<?php echo urlencode($_SERVER['REQUEST_URI']); ?>" class="block py-2">登录</a>
                <?php endif; ?>
                <a href="http://localhost:8000/admin" target="_blank" class="block py-2">后台管理</a>
            </div>
        </div>
    </header>

    <!-- 主内容区 -->
    <main class="max-w-6xl mx-auto px-4 py-12 flex-grow w-full">
        <div class="mb-8">
            <h1 class="text-3xl font-bold text-gray-800 mb-2 serif">我的收藏</h1>
            <p class="text-gray-500">
                共收藏 <?php echo $favorites['total']; ?> 篇文章
            </p>
        </div>

        <!-- 收藏提示 -->
        <div id="favoriteMessage" class="mb-6 p-4 rounded-lg hidden"></div>

        <!-- 文章列表 -->
        <?php if (empty($favorites['items'])): ?>
            <div class="bg-white rounded-2xl shadow-sm p-12 text-center">
                <div class="w-16 h-16 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-4">
                    <svg class="w-8 h-8 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z" />
                    </svg>
                </div>
                <h3 class="text-lg font-medium text-gray-800 mb-2">暂无收藏</h3>
                <p class="text-gray-500 mb-4">快去浏览文章，收藏你喜欢的内容吧！</p>
                <a href="/" class="inline-block bg-gradient-to-r from-blue-600 to-purple-600 hover:from-blue-700 hover:to-purple-700 text-white px-6 py-2 rounded-lg font-medium transition-all">
                    浏览文章
                </a>
            </div>
        <?php else: ?>
            <div class="space-y-6">
                <?php foreach ($favorites['items'] as $post): ?>
                    <article class="bg-white rounded-2xl shadow-sm overflow-hidden hover:shadow-md transition-shadow">
                        <div class="p-6 md:p-8">
                            <div class="flex items-start justify-between">
                                <div class="flex-1">
                                    <!-- 分类标签 -->
                                    <?php if (!empty($post['category_name'])): ?>
                                        <a href="/category.php?id=<?php echo $post['category_id']; ?>"
                                            class="inline-block px-3 py-1 bg-blue-100 text-blue-700 text-sm rounded-full mb-3 hover:bg-blue-200 transition-colors">
                                            <?php echo e($post['category_name']); ?>
                                        </a>
                                    <?php endif; ?>

                                    <!-- 标题 -->
                                    <h2 class="text-xl md:text-2xl font-bold text-gray-800 mb-3 serif hover:text-blue-600 transition-colors">
                                        <a href="/article.php?id=<?php echo $post['id']; ?>">
                                            <?php echo e($post['title']); ?>
                                        </a>
                                    </h2>

                                    <!-- 摘要 -->
                                    <?php if (!empty($post['excerpt'])): ?>
                                        <p class="text-gray-600 mb-4 line-clamp-2">
                                            <?php echo e($post['excerpt']); ?>
                                        </p>
                                    <?php endif; ?>

                                    <!-- 元信息 -->
                                    <div class="flex flex-wrap items-center gap-4 text-sm text-gray-500">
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
                                            收藏于 <?php echo formatDate($post['favorited_at']); ?>
                                        </span>
                                    </div>
                                </div>

                                <!-- 取消收藏按钮 -->
                                <button class="unfavorite-btn ml-4 inline-flex items-center px-3 py-2 rounded-full bg-red-100 text-red-600 hover:bg-red-200 transition-all" data-post-id="<?php echo $post['id']; ?>">
                                    <svg class="w-5 h-5 mr-1" fill="currentColor" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z" />
                                    </svg>
                                    <span>取消收藏</span>
                                </button>
                            </div>
                        </div>
                    </article>
                <?php endforeach; ?>
            </div>

            <!-- 分页 -->
            <?php if ($favorites['totalPages'] > 1): ?>
                <nav class="mt-12 flex justify-center">
                    <ul class="flex items-center space-x-2">
                        <?php if ($favorites['page'] > 1): ?>
                            <li>
                                <a href="?page=<?php echo $favorites['page'] - 1; ?>"
                                    class="px-4 py-2 bg-white rounded-lg text-gray-700 hover:bg-gray-100 transition-colors shadow-sm">
                                    上一页
                                </a>
                            </li>
                        <?php endif; ?>

                        <?php for ($i = 1; $i <= $favorites['totalPages']; $i++): ?>
                            <li>
                                <a href="?page=<?php echo $i; ?>"
                                    class="px-4 py-2 rounded-lg transition-colors <?php echo $i == $favorites['page'] ? 'bg-gradient-to-r from-blue-600 to-purple-600 text-white' : 'bg-white text-gray-700 hover:bg-gray-100 shadow-sm'; ?>">
                                    <?php echo $i; ?>
                                </a>
                            </li>
                        <?php endfor; ?>

                        <?php if ($favorites['page'] < $favorites['totalPages']): ?>
                            <li>
                                <a href="?page=<?php echo $favorites['page'] + 1; ?>"
                                    class="px-4 py-2 bg-white rounded-lg text-gray-700 hover:bg-gray-100 transition-colors shadow-sm">
                                    下一页
                                </a>
                            </li>
                        <?php endif; ?>
                    </ul>
                </nav>
            <?php endif; ?>
        <?php endif; ?>
    </main>

    <!-- 页脚 -->
    <footer class="bg-gray-800 text-gray-400 py-8">
        <div class="max-w-6xl mx-auto px-4 text-center">
            <p>©
                <?php echo date('Y'); ?> PHP-Blog. 基于 PHP + MySQL 构建
            </p>
        </div>
    </footer>

    <!-- JavaScript -->
    <script>
        // 取消收藏功能
        document.querySelectorAll('.unfavorite-btn').forEach(btn => {
            btn.addEventListener('click', async () => {
                const postId = btn.getAttribute('data-post-id');
                const favoriteMessage = document.getElementById('favoriteMessage');

                btn.disabled = true;

                try {
                    const formData = new FormData();
                    formData.append('post_id', postId);
                    formData.append('action', 'toggle');

                    const response = await fetch('/favorite-action.php', {
                        method: 'POST',
                        body: formData
                    });

                    const data = await response.json();

                    if (data.success && !data.favorited) {
                        // 显示成功消息
                        if (favoriteMessage) {
                            favoriteMessage.textContent = data.message;
                            favoriteMessage.classList.remove('hidden', 'bg-red-50', 'text-red-700', 'border-red-200');
                            favoriteMessage.classList.add('bg-green-50', 'text-green-700', 'border', 'border-green-200');
                            setTimeout(() => {
                                favoriteMessage.classList.add('hidden');
                            }, 3000);
                        }
                        // 刷新页面
                        setTimeout(() => {
                            window.location.reload();
                        }, 500);
                    } else {
                        if (favoriteMessage) {
                            favoriteMessage.textContent = data.message || '操作失败';
                            favoriteMessage.classList.remove('hidden', 'bg-green-50', 'text-green-700', 'border-green-200');
                            favoriteMessage.classList.add('bg-red-50', 'text-red-700', 'border', 'border-red-200');
                            setTimeout(() => {
                                favoriteMessage.classList.add('hidden');
                            }, 3000);
                        }
                    }
                } catch (error) {
                    console.error('取消收藏失败:', error);
                } finally {
                    btn.disabled = false;
                }
            });
        });
    </script>
</body>

</html>
