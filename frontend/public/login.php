<?php
require_once __DIR__ . '/functions.php';

if (getLoggedInUserId() > 0) {
    header('Location: /favorites.php');
    exit;
}

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    if (empty($username) || empty($password)) {
        $error = '请输入用户名和密码';
    } elseif (frontendLogin($username, $password)) {
        $redirect = $_GET['redirect'] ?? '/favorites.php';
        header('Location: ' . $redirect);
        exit;
    } else {
        $error = '用户名或密码错误';
    }
}
?>
<!DOCTYPE html>
<html lang="zh-CN">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>登录 - PHP-Blog</title>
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
                    <a href="/" class="pb-1 border-b-2 border-transparent hover:border-white/70 transition-colors">首页</a>
                    <a href="/about.php" class="pb-1 border-b-2 border-transparent hover:border-white/70 transition-colors">关于我</a>
                    <a href="/favorites.php" class="pb-1 border-b-2 border-transparent hover:border-white/70 transition-colors">我的收藏</a>
                    <a href="http://localhost:8000/admin" target="_blank" class="pb-1 border-b-2 border-transparent hover:border-white/70 transition-colors">后台管理</a>
                </nav>
            </div>
        </div>
    </header>

    <main class="flex-grow flex items-center justify-center py-12 px-4">
        <div class="bg-white rounded-2xl shadow-sm p-8 md:p-10 w-full max-w-md">
            <div class="text-center mb-8">
                <div class="w-16 h-16 bg-gradient-to-br from-blue-400 to-purple-500 rounded-full mx-auto flex items-center justify-center text-white text-2xl font-bold mb-4">
                    P
                </div>
                <h1 class="text-2xl font-bold text-gray-800">登录</h1>
                <p class="text-gray-500 text-sm mt-2">登录后即可收藏文章</p>
            </div>

            <?php if ($error): ?>
                <div class="mb-6 p-3 rounded-lg bg-red-50 text-red-700 border border-red-200 text-sm">
                    <?php echo e($error); ?>
                </div>
            <?php endif; ?>

            <form method="POST" class="space-y-5">
                <div>
                    <label for="username" class="block text-sm font-medium text-gray-700 mb-1">用户名</label>
                    <input type="text" id="username" name="username" required
                        class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent outline-none"
                        placeholder="请输入用户名">
                </div>
                <div>
                    <label for="password" class="block text-sm font-medium text-gray-700 mb-1">密码</label>
                    <input type="password" id="password" name="password" required
                        class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent outline-none"
                        placeholder="请输入密码">
                </div>
                <button type="submit"
                    class="w-full bg-blue-600 hover:bg-blue-700 text-white py-2.5 rounded-lg font-medium transition-colors">
                    登录
                </button>
            </form>

            <p class="text-center text-gray-400 text-sm mt-6">
                <a href="/" class="text-blue-600 hover:text-blue-700">← 返回首页</a>
            </p>
        </div>
    </main>

    <footer class="bg-gray-800 text-gray-400 py-6">
        <div class="max-w-6xl mx-auto px-4 text-center">
            <p>© <?php echo date('Y'); ?> PHP-Blog. 基于 PHP + MySQL 构建</p>
        </div>
    </footer>
</body>

</html>
