<?php
/**
 * 登录页面
 */

require_once __DIR__ . '/functions.php';

$message = null;

// 处理登出
if (isset($_GET['action']) && $_GET['action'] === 'logout') {
    frontendLogout();
    header('Location: /');
    exit;
}

// 处理登录
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    if (!empty($username) && !empty($password)) {
        $user = frontendLogin($username, $password);
        if ($user) {
            $redirect = $_GET['redirect'] ?? '/';
            header('Location: ' . $redirect);
            exit;
        } else {
            $message = ['type' => 'error', 'text' => '用户名或密码错误'];
        }
    } else {
        $message = ['type' => 'error', 'text' => '请填写用户名和密码'];
    }
}

// 如果已登录，跳转到首页
if (isUserLoggedIn()) {
    header('Location: /');
    exit;
}

$currentPath = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
$isHome = $currentPath === '/' || $currentPath === '/index.php';
$isAbout = $currentPath === '/about.php';
$isLogin = true;
$navBaseClass = 'pb-1 border-b-2 border-transparent hover:border-white/70 transition-colors';
$navActiveClass = 'pb-1 border-b-2 border-white/90';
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
    <link href="https://fonts.googleapis.com/css2?family=Noto+Serif+SC:wght@400;600;700&display=swap" rel="stylesheet">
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
                <a href="http://localhost:8000/admin" target="_blank" class="block py-2">后台管理</a>
            </div>
        </div>
    </header>

    <!-- 主内容区 -->
    <main class="max-w-6xl mx-auto px-4 py-12 flex-grow w-full">
        <div class="max-w-md mx-auto">
            <div class="bg-white rounded-2xl shadow-sm p-8">
                <h1 class="text-2xl font-bold text-gray-800 text-center mb-8">用户登录</h1>

                <!-- 提示消息 -->
                <?php if ($message): ?>
                    <div
                        class="mb-6 p-4 rounded-lg <?php echo $message['type'] === 'success' ? 'bg-green-50 text-green-700 border border-green-200' : 'bg-red-50 text-red-700 border border-red-200'; ?>">
                        <?php echo e($message['text']); ?>
                    </div>
                <?php endif; ?>

                <form method="POST" class="space-y-6">
                    <div>
                        <label for="username" class="block text-sm font-medium text-gray-700 mb-2">用户名</label>
                        <input type="text" id="username" name="username" required
                            class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent outline-none transition-all"
                            placeholder="请输入用户名">
                    </div>
                    <div>
                        <label for="password" class="block text-sm font-medium text-gray-700 mb-2">密码</label>
                        <input type="password" id="password" name="password" required
                            class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent outline-none transition-all"
                            placeholder="请输入密码">
                    </div>
                    <button type="submit"
                        class="w-full bg-gradient-to-r from-blue-600 to-purple-600 hover:from-blue-700 hover:to-purple-700 text-white px-6 py-3 rounded-lg font-medium transition-all shadow-md hover:shadow-lg">
                        登录
                    </button>
                </form>

                <div class="mt-6 text-center text-sm text-gray-500">
                    <p>演示账号：admin / admin123</p>
                </div>
            </div>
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
