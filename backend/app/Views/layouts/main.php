<!DOCTYPE html>
<html lang="zh-CN">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>
        <?php echo htmlspecialchars($title ?? 'PHP-Blog 后台管理'); ?> - PHP-Blog
    </title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        * {
            font-family: 'Inter', system-ui, -apple-system, sans-serif;
        }

        .sidebar-link {
            transition: all 0.2s ease;
        }

        .sidebar-link:hover {
            background-color: rgba(59, 130, 246, 0.1);
        }

        .sidebar-link.active {
            background-color: rgba(59, 130, 246, 0.15);
            border-left: 3px solid #3b82f6;
        }
    </style>
</head>

<body class="bg-gray-50 h-screen overflow-hidden">
    <!-- Mobile Header -->
    <div class="md:hidden bg-white shadow-sm px-4 h-16 flex items-center justify-between z-30 relative">
        <h1 class="text-xl font-bold text-gray-800">
            <span class="text-blue-600">PHP</span>-Blog
        </h1>
        <button id="mobileMenuBtn" class="text-gray-600 hover:text-gray-900 focus:outline-none">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path>
            </svg>
        </button>
    </div>

    <div class="flex h-[calc(100vh-4rem)] md:h-screen relative">
        <!-- Sidebar Backdrop -->
        <div id="sidebarBackdrop" class="fixed inset-0 bg-black/50 z-30 hidden transition-opacity opacity-0 md:hidden glass-effect"></div>

        <!-- 侧边栏 -->
        <aside id="sidebar" class="w-64 bg-white shadow-lg h-full fixed top-0 left-0 z-40 transform -translate-x-full md:translate-x-0 md:static transition-transform duration-300 flex flex-col">
            <div class="p-6 border-b border-gray-100 hidden md:block">
                <h1 class="text-xl font-bold text-gray-800">
                    <span class="text-blue-600">PHP</span>-Blog
                </h1>
                <p class="text-sm text-gray-500 mt-1">后台管理系统</p>
            </div>
            
            <!-- Mobile Close Button in Sidebar -->
            <div class="md:hidden p-4 border-b border-gray-100 flex justify-between items-center bg-white">
                <h1 class="text-xl font-bold text-gray-800">菜单</h1>
                <button id="sidebarCloseBtn" class="text-gray-500 hover:text-red-500">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                    </svg>
                </button>
            </div>

            <nav class="p-4 flex-1 overflow-y-auto">
                <ul class="space-y-2">
                    <li>
                        <a href="/admin/dashboard"
                            class="sidebar-link flex items-center px-4 py-3 text-gray-700 rounded-lg <?php echo strpos($_SERVER['REQUEST_URI'], '/dashboard') !== false ? 'active' : ''; ?>">
                            <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6">
                                </path>
                            </svg>
                            仪表盘
                        </a>
                    </li>
                    <li>
                        <a href="/admin/posts"
                            class="sidebar-link flex items-center px-4 py-3 text-gray-700 rounded-lg <?php echo strpos($_SERVER['REQUEST_URI'], '/posts') !== false ? 'active' : ''; ?>">
                            <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z">
                                </path>
                            </svg>
                            文章管理
                        </a>
                    </li>
                    <li>
                        <a href="/admin/categories"
                            class="sidebar-link flex items-center px-4 py-3 text-gray-700 rounded-lg <?php echo strpos($_SERVER['REQUEST_URI'], '/categories') !== false ? 'active' : ''; ?>">
                            <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z">
                                </path>
                            </svg>
                            分类管理
                        </a>
                    </li>
                    <li>
                        <a href="/admin/comments"
                            class="sidebar-link flex items-center px-4 py-3 text-gray-700 rounded-lg <?php echo strpos($_SERVER['REQUEST_URI'], '/comments') !== false ? 'active' : ''; ?>">
                            <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M7 8h10M7 12h4m1 8l-4-4H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-3l-4 4z">
                                </path>
                            </svg>
                            评论管理
                        </a>
                    </li>
                    <li>
                        <a href="/admin/users"
                            class="sidebar-link flex items-center px-4 py-3 text-gray-700 rounded-lg <?php echo strpos($_SERVER['REQUEST_URI'], '/users') !== false ? 'active' : ''; ?>">
                            <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z">
                                </path>
                            </svg>
                            用户管理
                        </a>
                    </li>
                </ul>
            </nav>

            <div class="p-4 border-t border-gray-100 mt-auto">
                <div class="flex items-center justify-between">
                    <div class="flex items-center">
                        <div class="w-8 h-8 bg-blue-100 rounded-full flex items-center justify-center">
                            <span class="text-blue-600 font-medium text-sm">
                                <?php echo mb_substr($_SESSION['username'] ?? 'A', 0, 1); ?>
                            </span>
                        </div>
                        <span class="ml-2 text-sm text-gray-700">
                            <?php echo htmlspecialchars($_SESSION['username'] ?? '管理员'); ?>
                        </span>
                    </div>
                    <a href="/admin/logout" class="text-gray-400 hover:text-red-500 transition-colors">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1">
                            </path>
                        </svg>
                    </a>
                </div>
            </div>
        </aside>

        <!-- 主内容区 -->
        <main class="flex-1 p-4 md:p-8 h-full overflow-y-auto w-full">
            <?php echo $content; ?>
        </main>
    </div>

    <!-- Toast 通知 -->
    <div id="toast" class="fixed top-4 right-4 z-50 hidden">
        <div class="bg-white rounded-lg shadow-lg border p-4 max-w-sm">
            <div class="flex items-center">
                <span id="toast-icon" class="mr-2"></span>
                <span id="toast-message" class="text-gray-800"></span>
            </div>
        </div>
    </div>

    <!-- 删除确认弹窗 -->
    <div id="confirmModal" class="fixed inset-0 z-50 hidden">
        <div class="absolute inset-0 bg-black/40"></div>
        <div class="relative h-full w-full flex items-center justify-center p-4">
            <div class="bg-white w-full max-w-md rounded-2xl shadow-xl border border-gray-100">
                <div class="p-6 border-b border-gray-100">
                    <h3 class="text-lg font-semibold text-gray-800">确认删除</h3>
                </div>
                <div class="p-6">
                    <p id="confirmMessage" class="text-gray-600">确定要删除吗？此操作不可恢复。</p>
                </div>
                <div class="p-4 border-t border-gray-100 flex justify-end gap-3">
                    <button id="confirmCancel"
                        class="px-4 py-2 rounded-lg border border-gray-300 text-gray-700 hover:bg-gray-50">
                        取消
                    </button>
                    <button id="confirmOk"
                        class="px-4 py-2 rounded-lg bg-red-600 text-white hover:bg-red-700">
                        删除
                    </button>
                </div>
            </div>
        </div>
    </div>

    <script>
        // Mobile Sidebar Toggle Logic
        const mobileMenuBtn = document.getElementById('mobileMenuBtn');
        const sidebarCloseBtn = document.getElementById('sidebarCloseBtn');
        const sidebar = document.getElementById('sidebar');
        const sidebarBackdrop = document.getElementById('sidebarBackdrop');

        function toggleSidebar() {
            const isClosed = sidebar.classList.contains('-translate-x-full');
            if (isClosed) {
                // Open
                sidebar.classList.remove('-translate-x-full');
                sidebarBackdrop.classList.remove('hidden');
                // Small delay to allow display:block to apply before opacity transition
                setTimeout(() => {
                    sidebarBackdrop.classList.add('opacity-100');
                    sidebarBackdrop.classList.remove('opacity-0');
                }, 10);
            } else {
                // Close
                sidebar.classList.add('-translate-x-full');
                sidebarBackdrop.classList.remove('opacity-100');
                sidebarBackdrop.classList.add('opacity-0');
                setTimeout(() => {
                    sidebarBackdrop.classList.add('hidden');
                }, 300); // Match transition duration
            }
        }

        if (mobileMenuBtn) {
            mobileMenuBtn.addEventListener('click', toggleSidebar);
        }

        if (sidebarCloseBtn) {
            sidebarCloseBtn.addEventListener('click', toggleSidebar);
        }

        if (sidebarBackdrop) {
            sidebarBackdrop.addEventListener('click', toggleSidebar);
        }

        let pendingDeleteForm = null;

        // 自动隐藏提示信息
        document.querySelectorAll('[data-auto-dismiss]').forEach((el) => {
            setTimeout(() => {
                el.classList.add('hidden');
            }, 3000);
        });

        // 必填校验（中文提示）
        const emailPattern = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
        document.querySelectorAll('form[data-validate="required"]').forEach((form) => {
            form.addEventListener('submit', (event) => {
                const fields = form.querySelectorAll('[data-required="true"]');
                for (const field of fields) {
                    const label = field.getAttribute('data-label') || '该字段';
                    let value = '';

                    if (field.getAttribute('data-tinymce') === 'true' && window.tinymce) {
                        const editor = window.tinymce.get(field.id);
                        value = editor ? editor.getContent({ format: 'text' }).trim() : '';
                        if (editor) {
                            editor.save();
                        }
                    } else {
                        value = (field.value || '').trim();
                    }

                    if (!value) {
                        event.preventDefault();
                        if (typeof showToast === 'function') {
                            showToast(label + '不能为空', 'error');
                        }
                        field.focus();
                        return;
                    }

                    if (field.getAttribute('data-type') === 'email' && !emailPattern.test(value)) {
                        event.preventDefault();
                        if (typeof showToast === 'function') {
                            showToast('请输入正确的邮箱地址', 'error');
                        }
                        field.focus();
                        return;
                    }
                }
            });
        });

        // Toast 通知函数
        function showToast(message, type = 'success') {
            const toast = document.getElementById('toast');
            const icon = document.getElementById('toast-icon');
            const msg = document.getElementById('toast-message');

            if (type === 'success') {
                icon.innerHTML = '<svg class="w-5 h-5 text-green-500" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path></svg>';
            } else {
                icon.innerHTML = '<svg class="w-5 h-5 text-red-500" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"></path></svg>';
            }

            msg.textContent = message;
            toast.classList.remove('hidden');

            setTimeout(() => {
                toast.classList.add('hidden');
            }, 3000);
        }

        // 确认删除
        function confirmDelete(form, itemName) {
            pendingDeleteForm = form;
            const modal = document.getElementById('confirmModal');
            const message = document.getElementById('confirmMessage');
            message.textContent = '确定要删除“' + itemName + '”吗？此操作不可恢复。';
            modal.classList.remove('hidden');
            return false;
        }

        document.getElementById('confirmCancel').addEventListener('click', () => {
            pendingDeleteForm = null;
            document.getElementById('confirmModal').classList.add('hidden');
        });

        document.getElementById('confirmOk').addEventListener('click', () => {
            if (pendingDeleteForm) {
                pendingDeleteForm.submit();
            }
            pendingDeleteForm = null;
            document.getElementById('confirmModal').classList.add('hidden');
        });
    </script>
</body>

</html>
