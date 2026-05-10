<?php
/**
 * 文章详情页
 */

require_once __DIR__ . '/functions.php';

$id = isset($_GET['id']) ? (int) $_GET['id'] : 0;
$post = getPost($id);

if (!$post) {
    header('Location: /');
    exit;
}

$comments = getComments($id);
$categories = getCategories();
$latestPosts = getLatestPosts(5);
$tags = [];
if (!empty($post['tags'])) {
    $tags = array_filter(array_map('trim', explode(',', $post['tags'])));
}

// 收藏相关
$isLoggedIn = isUserLoggedIn();
$isFavorited = false;
if ($isLoggedIn) {
    $isFavorited = isPostFavorited(getCurrentUserId(), $id);
}

$currentPath = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
$isHome = $currentPath === '/' || $currentPath === '/index.php';
$isAbout = $currentPath === '/about.php';
$isFavorites = false;
$navBaseClass = 'pb-1 border-b-2 border-transparent hover:border-white/70 transition-colors';
$navActiveClass = 'pb-1 border-b-2 border-white/90';

// 处理评论提交
$message = null;
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $content = trim($_POST['content'] ?? '');

    if (!empty($name) && !empty($email) && !empty($content)) {
        if (addComment($id, $name, $email, $content)) {
            $message = ['type' => 'success', 'text' => '评论提交成功，待审核后显示'];
        } else {
            $message = ['type' => 'error', 'text' => '评论提交失败，请重试'];
        }
    } else {
        $message = ['type' => 'error', 'text' => '请填写所有必填字段'];
    }
}
?>
<!DOCTYPE html>
<html lang="zh-CN">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>
        <?php echo e($post['title']); ?> - PHP-Blog
    </title>
    <meta name="description" content="<?php echo e($post['excerpt'] ?? ''); ?>">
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

        .prose h2 {
            font-size: 1.5rem;
            font-weight: 700;
            margin-top: 2rem;
            margin-bottom: 1rem;
            color: #1f2937;
        }

        .prose h3 {
            font-size: 1.25rem;
            font-weight: 600;
            margin-top: 1.5rem;
            margin-bottom: 0.75rem;
            color: #374151;
        }

        .prose p {
            margin-bottom: 1rem;
            line-height: 1.8;
            color: #4b5563;
        }

        .prose ul,
        .prose ol {
            margin-bottom: 1rem;
            padding-left: 1.5rem;
        }

        .prose li {
            margin-bottom: 0.5rem;
            color: #4b5563;
        }

        .prose ul {
            list-style-type: disc;
        }

        .prose ol {
            list-style-type: decimal;
        }

        .prose code {
            background: #f3f4f6;
            padding: 0.125rem 0.375rem;
            border-radius: 0.25rem;
            font-size: 0.875rem;
        }

        .prose pre {
            background: #1f2937;
            color: #e5e7eb;
            padding: 1rem;
            border-radius: 0.5rem;
            overflow-x: auto;
            margin-bottom: 1rem;
        }

        .prose pre code {
            background: transparent;
            padding: 0;
        }

        .prose strong {
            font-weight: 600;
            color: #1f2937;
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
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            <!-- 文章内容 -->
            <article class="lg:col-span-2">
                <div class="bg-white rounded-2xl shadow-sm overflow-hidden">
                    <div class="p-6 md:p-10">
                        <!-- 面包屑导航 -->
                        <nav class="flex items-center text-sm text-gray-500 mb-6">
                            <a href="/" class="hover:text-blue-600">首页</a>
                            <svg class="w-4 h-4 mx-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M9 5l7 7-7 7" />
                            </svg>
                            <?php if ($post['category_name']): ?>
                                <a href="/category.php?id=<?php echo $post['category_id']; ?>" class="hover:text-blue-600">
                                    <?php echo e($post['category_name']); ?>
                                </a>
                                <svg class="w-4 h-4 mx-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M9 5l7 7-7 7" />
                                </svg>
                            <?php endif; ?>
                            <span class="text-gray-700">文章详情</span>
                        </nav>

                        <!-- 标签 -->
                        <?php if (!empty($tags)): ?>
                            <div class="flex flex-wrap items-center gap-2 mb-4">
                                <?php foreach ($tags as $tag): ?>
                                    <span class="inline-block px-3 py-1 bg-gray-100 text-gray-700 text-sm rounded-full">
                                        <?php echo e($tag); ?>
                                    </span>
                                <?php endforeach; ?>
                            </div>
                        <?php endif; ?>

                        <!-- 标题 -->
                        <h1 class="text-2xl md:text-3xl font-bold text-gray-800 mb-6 serif leading-tight">
                            <?php echo e($post['title']); ?>
                        </h1>

                        <!-- 元信息 -->
                        <div class="flex flex-wrap items-center justify-between text-sm text-gray-500 mb-8 pb-8 border-b border-gray-100">
                            <div class="flex flex-wrap items-center gap-4 mb-4 md:mb-0">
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
                                    发布于
                                    <?php echo formatDate($post['created_at']); ?>
                                </span>
                                <?php if ($post['updated_at'] !== $post['created_at']): ?>
                                    <span class="flex items-center">
                                        <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15" />
                                        </svg>
                                        更新于
                                        <?php echo formatDate($post['updated_at']); ?>
                                    </span>
                                <?php endif; ?>
                            </div>
                            <!-- 收藏按钮 -->
                            <div>
                                <?php if ($isLoggedIn): ?>
                                    <button id="favoriteBtn" data-post-id="<?php echo $id; ?>" data-favorited="<?php echo $isFavorited ? 'true' : 'false'; ?>"
                                        class="inline-flex items-center px-4 py-2 rounded-full transition-all <?php echo $isFavorited ? 'bg-red-100 text-red-600 hover:bg-red-200' : 'bg-gray-100 text-gray-600 hover:bg-gray-200'; ?>">
                                        <svg id="favoriteIcon" class="w-5 h-5 mr-1" fill="<?php echo $isFavorited ? 'currentColor' : 'none'; ?>" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z" />
                                        </svg>
                                        <span id="favoriteText"><?php echo $isFavorited ? '已收藏' : '收藏'; ?></span>
                                    </button>
                                <?php else: ?>
                                    <a href="/login.php?redirect=<?php echo urlencode($_SERVER['REQUEST_URI']); ?>"
                                        class="inline-flex items-center px-4 py-2 rounded-full bg-gray-100 text-gray-600 hover:bg-gray-200 transition-all">
                                        <svg class="w-5 h-5 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z" />
                                        </svg>
                                        <span>收藏</span>
                                    </a>
                                <?php endif; ?>
                            </div>
                        </div>

                        <!-- 收藏提示消息 -->
                        <div id="favoriteMessage" class="mb-6 p-4 rounded-lg hidden"></div>

                        <!-- 文章内容 -->
                        <div class="prose max-w-none">
                            <?php echo $post['content']; ?>
                        </div>
                    </div>
                </div>

                <!-- 评论区 -->
                <div class="bg-white rounded-2xl shadow-sm mt-8 p-6 md:p-10">
                    <h3 class="text-xl font-bold text-gray-800 mb-6 flex items-center">
                        <svg class="w-6 h-6 mr-2 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M7 8h10M7 12h4m1 8l-4-4H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-3l-4 4z" />
                        </svg>
                        评论 (
                        <?php echo count($comments); ?>)
                    </h3>

                    <!-- 提示消息 -->
                    <?php if ($message): ?>
                        <div
                            class="mb-6 p-4 rounded-lg <?php echo $message['type'] === 'success' ? 'bg-green-50 text-green-700 border border-green-200' : 'bg-red-50 text-red-700 border border-red-200'; ?>">
                            <?php echo e($message['text']); ?>
                        </div>
                    <?php endif; ?>
                    <div id="clientMessage"
                        class="mb-6 p-4 rounded-lg bg-red-50 text-red-700 border border-red-200 hidden">
                        提示
                    </div>

                    <!-- 评论列表 -->
                    <?php if (empty($comments)): ?>
                        <p class="text-gray-500 mb-8">暂无评论，快来抢沙发吧！</p>
                    <?php else: ?>
                        <div class="space-y-6 mb-8">
                            <?php foreach ($comments as $comment): ?>
                                <div class="flex">
                                    <div
                                        class="w-10 h-10 bg-gray-200 rounded-full flex items-center justify-center flex-shrink-0">
                                        <span class="text-gray-600 font-medium">
                                            <?php echo mb_substr($comment['author_name'], 0, 1); ?>
                                        </span>
                                    </div>
                                    <div class="ml-4 flex-1">
                                        <div class="flex items-center mb-1">
                                            <span class="font-medium text-gray-800">
                                                <?php echo e($comment['author_name']); ?>
                                            </span>
                                            <span class="text-sm text-gray-400 ml-2">
                                                <?php echo formatDate($comment['created_at']); ?>
                                            </span>
                                        </div>
                                        <p class="text-gray-600">
                                            <?php echo e($comment['content']); ?>
                                        </p>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>

                    <!-- 发表评论表单 -->
                    <div class="border-t border-gray-100 pt-8">
                        <h4 class="text-lg font-semibold text-gray-800 mb-4">发表评论</h4>
                        <form method="POST" class="space-y-4" id="commentForm" novalidate>
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                <div>
                                    <label for="name" class="block text-sm font-medium text-gray-700 mb-1">姓名 *</label>
                                    <input type="text" id="name" name="name" data-required="true" data-label="姓名"
                                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent outline-none">
                                </div>
                                <div>
                                    <label for="email" class="block text-sm font-medium text-gray-700 mb-1">邮箱 *</label>
                                    <input type="email" id="email" name="email" data-required="true" data-label="邮箱"
                                        data-type="email"
                                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent outline-none">
                                </div>
                            </div>
                            <div>
                                <label for="content" class="block text-sm font-medium text-gray-700 mb-1">评论内容 *</label>
                                <textarea id="content" name="content" rows="4" data-required="true" data-label="评论内容"
                                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent outline-none"></textarea>
                            </div>
                            <button type="submit"
                                class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-2 rounded-lg font-medium transition-colors">
                                提交评论
                            </button>
                        </form>
                        <script>
                            const commentForm = document.getElementById('commentForm');
                            if (commentForm) {
                                commentForm.addEventListener('submit', (event) => {
                                    const fields = commentForm.querySelectorAll('[data-required="true"]');
                                    const emailPattern = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
                                    for (const field of fields) {
                                        const label = field.getAttribute('data-label') || '该字段';
                                        const value = (field.value || '').trim();
                                        if (!value) {
                                            event.preventDefault();
                                            const msg = label + '不能为空';
                                            const clientMessage = document.getElementById('clientMessage');
                                            if (clientMessage) {
                                                clientMessage.textContent = msg;
                                                clientMessage.classList.remove('hidden');
                                                setTimeout(() => {
                                                    clientMessage.classList.add('hidden');
                                                }, 3000);
                                            }
                                            field.focus();
                                            return;
                                        }

                                        if (field.getAttribute('data-type') === 'email' && !emailPattern.test(value)) {
                                            event.preventDefault();
                                            const msg = '请输入正确的邮箱地址';
                                            const clientMessage = document.getElementById('clientMessage');
                                            if (clientMessage) {
                                                clientMessage.textContent = msg;
                                                clientMessage.classList.remove('hidden');
                                                setTimeout(() => {
                                                    clientMessage.classList.add('hidden');
                                                }, 3000);
                                            }
                                            field.focus();
                                            return;
                                        }
                                    }
                                });
                            }
                        </script>

                        <!-- 收藏功能脚本 -->
                        <script>
                            const favoriteBtn = document.getElementById('favoriteBtn');
                            if (favoriteBtn) {
                                favoriteBtn.addEventListener('click', async () => {
                                    const postId = favoriteBtn.getAttribute('data-post-id');
                                    const isFavorited = favoriteBtn.getAttribute('data-favorited') === 'true';
                                    const favoriteIcon = document.getElementById('favoriteIcon');
                                    const favoriteText = document.getElementById('favoriteText');
                                    const favoriteMessage = document.getElementById('favoriteMessage');

                                    // 禁用按钮防止重复点击
                                    favoriteBtn.disabled = true;

                                    try {
                                        const formData = new FormData();
                                        formData.append('post_id', postId);
                                        formData.append('action', 'toggle');

                                        const response = await fetch('/favorite-action.php', {
                                            method: 'POST',
                                            body: formData
                                        });

                                        const data = await response.json();

                                        if (data.success) {
                                            // 更新 UI
                                            if (data.favorited) {
                                                favoriteBtn.classList.remove('bg-gray-100', 'text-gray-600', 'hover:bg-gray-200');
                                                favoriteBtn.classList.add('bg-red-100', 'text-red-600', 'hover:bg-red-200');
                                                favoriteIcon.setAttribute('fill', 'currentColor');
                                                favoriteText.textContent = '已收藏';
                                                favoriteBtn.setAttribute('data-favorited', 'true');
                                            } else {
                                                favoriteBtn.classList.remove('bg-red-100', 'text-red-600', 'hover:bg-red-200');
                                                favoriteBtn.classList.add('bg-gray-100', 'text-gray-600', 'hover:bg-gray-200');
                                                favoriteIcon.setAttribute('fill', 'none');
                                                favoriteText.textContent = '收藏';
                                                favoriteBtn.setAttribute('data-favorited', 'false');
                                            }

                                            // 显示提示消息
                                            if (favoriteMessage) {
                                                favoriteMessage.textContent = data.message;
                                                favoriteMessage.classList.remove('hidden', 'bg-green-50', 'text-green-700', 'border-green-200', 'bg-red-50', 'text-red-700', 'border-red-200');
                                                favoriteMessage.classList.add(data.favorited ? 'bg-green-50' : 'bg-blue-50', data.favorited ? 'text-green-700' : 'text-blue-700', 'border', data.favorited ? 'border-green-200' : 'border-blue-200');
                                                setTimeout(() => {
                                                    favoriteMessage.classList.add('hidden');
                                                }, 3000);
                                            }
                                        } else if (data.need_login) {
                                            // 需要登录，跳转到登录页
                                            window.location.href = '/login.php?redirect=' + encodeURIComponent(window.location.href);
                                        } else {
                                            if (favoriteMessage) {
                                                favoriteMessage.textContent = data.message;
                                                favoriteMessage.classList.remove('hidden', 'bg-green-50', 'text-green-700', 'border-green-200');
                                                favoriteMessage.classList.add('bg-red-50', 'text-red-700', 'border', 'border-red-200');
                                                setTimeout(() => {
                                                    favoriteMessage.classList.add('hidden');
                                                }, 3000);
                                            }
                                        }
                                    } catch (error) {
                                        console.error('收藏操作失败:', error);
                                    } finally {
                                        favoriteBtn.disabled = false;
                                    }
                                });
                            }
                        </script>
                    </div>
                </div>
            </article>

            <!-- 侧边栏 -->
            <aside class="space-y-8">
                <!-- 关于我 -->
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
                                    class="text-gray-700 hover:text-blue-600 text-sm line-clamp-2 transition-colors <?php echo $latestPost['id'] == $id ? 'text-blue-600 font-medium' : ''; ?>">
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
