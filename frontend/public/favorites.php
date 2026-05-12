<?php
/**
 * 我的收藏页面
 */

require_once __DIR__ . '/functions.php';

// 未登录则跳转到登录页
if (!isLoggedIn()) {
    header('Location: /login.php');
    exit;
}

// 处理取消收藏
$message = null;
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'remove_favorite') {
    $postId = (int)($_POST['post_id'] ?? 0);
    if ($postId > 0) {
        if (removeFavorite($postId)) {
            $message = ['type' => 'success', 'text' => '已取消收藏'];
        } else {
            $message = ['type' => 'error', 'text' => '取消收藏失败'];
        }
    }
}

$page = (int)($_GET['page'] ?? 1);
$perPage = 10;
$favorites = getUserFavorites($page, $perPage);
$currentUser = getCurrentUser();

$categories = getCategories();
$latestPosts = getLatestPosts(5);
$currentPath = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
$isHome = $currentPath === '/' || $currentPath === '/index.php';
$isAbout = $currentPath === '/about.php';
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
    <style>
        body {
            font-family: 'Inter', system-ui, -apple-system, sans-serif;
        }

        .gradient-bg {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        }

        .line-clamp-2 {
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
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
                    <a href="/favorites.php" class="<?php echo $navActiveClass; ?>">我的收藏</a>
                    <a href="/about.php" class="<?php echo $isAbout ? $navActiveClass : $navBaseClass; ?>">关于我</a>
                    <a href="http://localhost:8000/admin" target="_blank" class="<?php echo $navBaseClass; ?>">
                        后台管理
                    </a>
                    <div class="flex items-center space-x-2 border-l border-white/30 pl-6">
                        <span class="text-sm">欢迎，<?php echo e($currentUser['username']); ?></span>
                        <a href="/login.php?logout=1"
                            class="text-sm px-3 py-1 bg-white/20 hover:bg-white/30 rounded transition-colors">
                            退出
                        </a>
                    </div>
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
                <a href="/favorites.php" class="block py-2 font-semibold underline">我的收藏</a>
                <a href="/about.php" class="block py-2 <?php echo $isAbout ? 'font-semibold underline' : ''; ?>">关于我</a>
                <a href="http://localhost:8000/admin" target="_blank" class="block py-2">后台管理</a>
                <div class="mt-4 pt-4 border-t border-white/20">
                    <p class="text-sm mb-2">欢迎，<?php echo e($currentUser['username']); ?></p>
                    <a href="/login.php?logout=1"
                        class="inline-block text-sm px-3 py-1 bg-white/20 hover:bg-white/30 rounded transition-colors">
                        退出登录
                    </a>
                </div>
            </div>
        </div>
    </header>

    <!-- 主内容区 -->
    <main class="max-w-6xl mx-auto px-4 py-12 flex-grow w-full">
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            <!-- 收藏列表 -->
            <div class="lg:col-span-2">
                <div class="bg-white rounded-2xl shadow-sm p-6 md:p-8">
                    <h1 class="text-2xl font-bold text-gray-800 mb-6 flex items-center">
                        <svg class="w-7 h-7 mr-3 text-red-500" fill="currentColor" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z" />
                        </svg>
                        我的收藏
                        <span class="ml-3 text-sm font-normal text-gray-500">
                            共 <?php echo $favorites['total']; ?> 篇文章
                        </span>
                    </h1>

                    <!-- 提示消息 -->
                    <?php if ($message): ?>
                        <div
                            class="mb-6 p-4 rounded-lg <?php echo $message['type'] === 'success' ? 'bg-green-50 text-green-700 border border-green-200' : 'bg-red-50 text-red-700 border border-red-200'; ?>">
                            <?php echo e($message['text']); ?>
                        </div>
                    <?php endif; ?>

                    <!-- 收藏列表 -->
                    <?php if (empty($favorites['items'])): ?>
                        <div class="text-center py-16">
                            <svg class="w-16 h-16 mx-auto text-gray-300 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                    d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z" />
                            </svg>
                            <p class="text-gray-500 mb-4">暂无收藏的文章</p>
                            <a href="/"
                                class="inline-block bg-blue-600 hover:bg-blue-700 text-white px-6 py-2 rounded-lg font-medium transition-colors">
                                去发现文章
                            </a>
                        </div>
                    <?php else: ?>
                        <div class="space-y-6">
                            <?php foreach ($favorites['items'] as $favorite): ?>
                                <article
                                    class="border border-gray-100 rounded-xl p-5 hover:shadow-md transition-shadow">
                                    <div class="flex items-start justify-between">
                                        <div class="flex-1">
                                            <!-- 分类标签 -->
                                            <?php if ($favorite['category_name']): ?>
                                                <a href="/category.php?id=<?php echo $favorite['category_id']; ?>"
                                                    class="inline-block px-2 py-1 bg-blue-50 text-blue-600 text-xs rounded mb-2 hover:bg-blue-100 transition-colors">
                                                    <?php echo e($favorite['category_name']); ?>
                                                </a>
                                            <?php endif; ?>

                                            <!-- 标题 -->
                                            <h2 class="text-lg font-semibold text-gray-800 mb-2 hover:text-blue-600">
                                                <a href="/article.php?id=<?php echo $favorite['post_id']; ?>">
                                                    <?php echo e($favorite['title']); ?>
                                                </a>
                                            </h2>

                                            <!-- 摘要 -->
                                            <?php if ($favorite['excerpt']): ?>
                                                <p class="text-gray-600 text-sm line-clamp-2 mb-3">
                                                    <?php echo e($favorite['excerpt']); ?>
                                                </p>
                                            <?php endif; ?>

                                            <!-- 元信息 -->
                                            <div class="flex items-center text-xs text-gray-400">
                                                <span class="flex items-center">
                                                    <svg class="w-3.5 h-3.5 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                            d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                                                    </svg>
                                                    <?php echo e($favorite['author_name']); ?>
                                                </span>
                                                <span class="mx-2">·</span>
                                                <span class="flex items-center">
                                                    <svg class="w-3.5 h-3.5 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                            d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                                    </svg>
                                                    收藏于 <?php echo formatDate($favorite['created_at']); ?>
                                                </span>
                                            </div>
                                        </div>

                                        <!-- 取消收藏按钮 -->
                                        <form method="POST" class="ml-4 flex-shrink-0"
                                            onsubmit="return confirm('确定要取消收藏吗？');">
                                            <input type="hidden" name="action" value="remove_favorite">
                                            <input type="hidden" name="post_id" value="<?php echo $favorite['post_id']; ?>">
                                            <button type="submit"
                                                class="p-2 text-gray-400 hover:text-red-500 hover:bg-red-50 rounded-lg transition-colors"
                                                title="取消收藏">
                                                <svg class="w-5 h-5" fill="currentColor" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                        d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                                </svg>
                                            </button>
                                        </form>
                                    </div>
                                </article>
                            <?php endforeach; ?>
                        </div>

                        <!-- 分页 -->
                        <?php if ($favorites['totalPages'] > 1): ?>
                            <div class="flex items-center justify-between mt-8 pt-6 border-t border-gray-100">
                                <span class="text-sm text-gray-500">
                                    第 <?php echo $favorites['page']; ?> / <?php echo $favorites['totalPages']; ?> 页
                                </span>
                                <div class="flex space-x-2">
                                    <?php if ($favorites['page'] > 1): ?>
                                        <a href="?page=<?php echo $favorites['page'] - 1; ?>"
                                            class="px-4 py-2 border border-gray-300 rounded-lg text-gray-700 hover:bg-gray-50 transition-colors">
                                            上一页
                                        </a>
                                    <?php endif; ?>
                                    <?php if ($favorites['page'] < $favorites['totalPages']): ?>
                                        <a href="?page=<?php echo $favorites['page'] + 1; ?>"
                                            class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition-colors">
                                            下一页
                                        </a>
                                    <?php endif; ?>
                                </div>
                            </div>
                        <?php endif; ?>
                    <?php endif; ?>
                </div>
            </div>

            <!-- 侧边栏 -->
            <aside class="space-y-8">
                <!-- 用户信息 -->
                <div class="bg-white rounded-2xl shadow-sm p-6">
                    <h3 class="text-lg font-bold text-gray-800 mb-4 flex items-center">
                        <svg class="w-5 h-5 mr-2 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                        </svg>
                        个人中心
                    </h3>
                    <div class="text-center">
                        <div
                            class="w-16 h-16 bg-gradient-to-br from-blue-400 to-purple-500 rounded-full mx-auto flex items-center justify-center text-white text-xl font-bold mb-3">
                            <?php echo mb_strtoupper(mb_substr($currentUser['username'], 0, 1)); ?>
                        </div>
                        <p class="font-medium text-gray-800"><?php echo e($currentUser['username']); ?></p>
                        <p class="text-sm text-gray-500 mt-1"><?php echo e($currentUser['email']); ?></p>
                    </div>
                    <div class="mt-4 pt-4 border-t border-gray-100 grid grid-cols-2 gap-4 text-center">
                        <div>
                            <p class="text-2xl font-bold text-blue-600"><?php echo $favorites['total']; ?></p>
                            <p class="text-xs text-gray-500">收藏文章</p>
                        </div>
                        <div>
                            <p class="text-2xl font-bold text-purple-600">—</p>
                            <p class="text-xs text-gray-500">发布文章</p>
                        </div>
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

                <!-- 分类 -->
                <div class="bg-white rounded-2xl shadow-sm p-6">
                    <h3 class="text-lg font-bold text-gray-800 mb-4 flex items-center">
                        <svg class="w-5 h-5 mr-2 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z" />
                        </svg>
                        文章分类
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
