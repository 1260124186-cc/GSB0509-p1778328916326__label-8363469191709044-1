<!DOCTYPE html>
<html lang="zh-CN">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>管理员登录 - PHP-Blog</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        * {
            font-family: 'Inter', system-ui, -apple-system, sans-serif;
        }

        .login-bg {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        }

        .glass {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
        }
    </style>
</head>

<body class="login-bg min-h-screen flex items-center justify-center p-4">
    <div class="glass rounded-2xl shadow-2xl w-full max-w-md p-8">
        <!-- Logo -->
        <div class="text-center mb-8">
            <h1 class="text-3xl font-bold text-gray-800">
                <span class="text-blue-600">PHP</span>-Blog
            </h1>
            <p class="text-gray-500 mt-2">后台管理系统</p>
        </div>

        <!-- Flash 消息 -->
        <?php if (!empty($flash)): ?>
            <div data-auto-dismiss
                class="mb-6 p-4 rounded-lg <?php echo $flash['type'] === 'error' ? 'bg-red-50 text-red-700 border border-red-200' : 'bg-green-50 text-green-700 border border-green-200'; ?>">
                <div class="flex items-center">
                    <?php if ($flash['type'] === 'error'): ?>
                        <svg class="w-5 h-5 mr-2" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd"
                                d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z"
                                clip-rule="evenodd" />
                        </svg>
                    <?php else: ?>
                        <svg class="w-5 h-5 mr-2" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd"
                                d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z"
                                clip-rule="evenodd" />
                        </svg>
                    <?php endif; ?>
                    <span>
                        <?php echo htmlspecialchars($flash['message']); ?>
                    </span>
                </div>
            </div>
        <?php endif; ?>
        <div id="clientFlash" data-auto-dismiss
            class="mb-6 p-4 rounded-lg bg-red-50 text-red-700 border border-red-200 hidden">
            <div class="flex items-center">
                <svg class="w-5 h-5 mr-2" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd"
                        d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z"
                        clip-rule="evenodd" />
                </svg>
                <span>提示</span>
            </div>
        </div>

        <!-- 登录表单 -->
        <form action="/admin/login" method="POST" class="space-y-6" data-validate="required" novalidate>
            <div>
                <label for="username" class="block text-sm font-medium text-gray-700 mb-2">用户名</label>
                <input type="text" id="username" name="username" data-required="true" data-label="用户名"
                    class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all outline-none"
                    placeholder="请输入用户名">
            </div>

            <div>
                <label for="password" class="block text-sm font-medium text-gray-700 mb-2">密码</label>
                <input type="password" id="password" name="password" data-required="true" data-label="密码"
                    class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all outline-none"
                    placeholder="请输入密码">
            </div>

            <button type="submit"
                class="w-full bg-gradient-to-r from-blue-500 to-purple-600 text-white py-3 rounded-lg font-medium hover:from-blue-600 hover:to-purple-700 transition-all transform hover:scale-[1.02] shadow-lg">
                登录
            </button>
        </form>

        <!-- 提示信息 -->
        <div class="mt-6 text-center text-sm text-gray-500">
            <p>默认账号：admin / admin123</p>
        </div>

        <!-- 返回前台 -->
        <div class="mt-4 text-center">
            <a href="http://localhost:3000" class="text-blue-600 hover:text-blue-700 text-sm font-medium">
                ← 返回博客首页
            </a>
        </div>
    </div>
    <script>
        document.querySelectorAll('[data-auto-dismiss]').forEach((el) => {
            setTimeout(() => {
                el.classList.add('hidden');
            }, 3000);
        });

        const emailPattern = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
        document.querySelectorAll('form[data-validate="required"]').forEach((form) => {
            form.addEventListener('submit', (event) => {
                const fields = form.querySelectorAll('[data-required="true"]');
                for (const field of fields) {
                    const label = field.getAttribute('data-label') || '该字段';
                    const value = (field.value || '').trim();
                    if (!value) {
                        event.preventDefault();
                        field.focus();
                        const msg = label + '不能为空';
                        const flash = document.getElementById('clientFlash') || document.querySelector('[data-auto-dismiss]');
                        if (flash) {
                            const text = flash.querySelector('span');
                            if (text) {
                                text.textContent = msg;
                            }
                            flash.classList.remove('hidden');
                            setTimeout(() => {
                                flash.classList.add('hidden');
                            }, 3000);
                        }
                        return;
                    }

                    if (field.getAttribute('data-type') === 'email' && !emailPattern.test(value)) {
                        event.preventDefault();
                        field.focus();
                        const msg = '请输入正确的邮箱地址';
                        const flash = document.getElementById('clientFlash') || document.querySelector('[data-auto-dismiss]');
                        if (flash) {
                            const text = flash.querySelector('span');
                            if (text) {
                                text.textContent = msg;
                            }
                            flash.classList.remove('hidden');
                            setTimeout(() => {
                                flash.classList.add('hidden');
                            }, 3000);
                        }
                        return;
                    }
                }
            });
        });
    </script>
</body>

</html>