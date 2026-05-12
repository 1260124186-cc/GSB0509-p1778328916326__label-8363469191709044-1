<?php
/**
 * 搜索页面
 */
require_once __DIR__ . '/functions.php';

$keyword = isset($_GET['q']) ? trim($_GET['q']) : '';
$categoryId = isset($_GET['category_id']) ? (int) $_GET['category_id'] : 0;
$category = $categoryId ? getCategory($categoryId) : null;
$page = isset($_GET['page']) ? (int) $_GET['page'] : 1;
$posts = ['items' => [], 'total' => 0, 'page' => 1, 'totalPages' => 0];
if (!empty($keyword)) {
    $posts = searchPosts($keyword, $page, 5, $category ? $category['id'] : null);
} else {
    // 如果没有关键词，显示所有文章（或当前分类下的文章）
    if ($category) {
        $posts = getPostsByCategory($category['id'], $page, 5);
    } else {
        $posts = getPosts($page, 5);
    }
}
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
    <title>搜索:
        <?php echo e($keyword); ?> - PHP-Blog
    </title>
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

    <div class="gradient-bg pb-12">
        <div class="max-w-2xl mx-auto px-4">
            <form action="/search.php" method="GET" class="relative">
                <?php if ($category): ?>
                    <input type="hidden" name="category_id" value="<?php echo $category['id']; ?>">
                <?php endif; ?>
                <input type="text" name="q" value="<?php echo e($keyword); ?>" placeholder="搜索文章..."
                    class="w-full px-6 py-4 rounded-full text-gray-800 shadow-lg focus:outline-none">
                <button type="submit" class="absolute right-4 top-1/2 -translate-y-1/2 text-gray-400">🔍</button>
            </form>
            <?php if ($category): ?>
                <p class="text-white/80 mt-4 text-center">当前分类：
                    <?php echo e($category['name']); ?>
                </p>
            <?php endif; ?>
        </div>
    </div>

    <main class="max-w-4xl mx-auto px-4 py-12 flex-grow w-full">
        <?php if (empty($posts['items'])): ?>
            <div class="bg-white rounded-2xl p-12 text-center">
                <p class="text-gray-500">
                    <?php if (!empty($keyword)): ?>
                        未找到与 "<?php echo e($keyword); ?>" 相关的文章
                    <?php else: ?>
                        暂无文章
                    <?php endif; ?>
                </p>
            </div>
        <?php else: ?>
            <?php if (!empty($keyword)): ?>
            <h2 class="text-xl font-bold mb-6">搜索 "
                <?php echo e($keyword); ?>" 共
                <?php echo $posts['total']; ?> 篇
            </h2>
            <?php else: ?>
            <h2 class="text-xl font-bold mb-6">全部文章 共 <?php echo $posts['total']; ?> 篇</h2>
            <?php endif; ?>
            <?php foreach ($posts['items'] as $post): ?>
                <article class="bg-white rounded-2xl p-6 mb-6 shadow-sm hover:shadow-md transition-shadow">
                    <h3 class="text-xl font-bold mb-2"><a href="/article.php?id=<?php echo $post['id']; ?>"
                            class="hover:text-blue-600">
                            <?php echo e($post['title']); ?>
                        </a></h3>
                    <p class="text-gray-600 mb-3">
                        <?php echo e($post['excerpt'] ?? ''); ?>
                    </p>
                    <div class="text-sm text-gray-500">
                        <?php echo formatDate($post['created_at']); ?>
                    </div>
                </article>
            <?php endforeach; ?>
            <?php if ($posts['totalPages'] > 1): ?>
                <div class="flex justify-center space-x-4 pt-4">
                    <?php if ($posts['page'] > 1): ?><a
                            href="?q=<?php echo urlencode($keyword); ?>&page=<?php echo $posts['page'] - 1; ?><?php echo $category ? '&category_id=' . $category['id'] : ''; ?>"
                            class="px-4 py-2 bg-white rounded-lg shadow">上一页</a>
                    <?php endif; ?>
                    <?php if ($posts['page'] < $posts['totalPages']): ?><a
                            href="?q=<?php echo urlencode($keyword); ?>&page=<?php echo $posts['page'] + 1; ?><?php echo $category ? '&category_id=' . $category['id'] : ''; ?>"
                            class="px-4 py-2 bg-white rounded-lg shadow">下一页</a>
                    <?php endif; ?>
                </div>
            <?php endif; ?>
        <?php endif; ?>
    </main>

    <footer class="bg-gray-800 text-gray-400 py-8 text-center">
        <p>©
            <?php echo date('Y'); ?> PHP-Blog
        </p>
    </footer>
</body>

</html>
