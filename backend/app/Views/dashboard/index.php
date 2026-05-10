<!-- 仪表盘页面 -->

<!-- Flash 消息 -->
<?php if (!empty($flash)): ?>
    <div data-auto-dismiss
        class="mb-6 p-4 rounded-lg <?php echo $flash['type'] === 'error' ? 'bg-red-50 text-red-700 border border-red-200' : 'bg-green-50 text-green-700 border border-green-200'; ?>">
        <div class="flex items-center">
            <?php if ($flash['type'] === 'success'): ?>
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

<!-- 页面标题 -->
<div class="mb-8">
    <h1 class="text-2xl font-bold text-gray-800">仪表盘</h1>
    <p class="text-gray-500 mt-1">欢迎回来，
        <?php echo htmlspecialchars($_SESSION['username'] ?? '管理员'); ?>！
    </p>
</div>

<!-- 统计卡片 -->
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
    <!-- 文章数 -->
    <div class="bg-white rounded-xl shadow-sm p-6 border border-gray-100 hover:shadow-md transition-shadow">
        <div class="flex items-center">
            <div class="p-3 bg-blue-100 rounded-lg">
                <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z" />
                </svg>
            </div>
            <div class="ml-4">
                <p class="text-sm text-gray-500">文章总数</p>
                <p class="text-2xl font-bold text-gray-800">
                    <?php echo $stats['posts']; ?>
                </p>
            </div>
        </div>
    </div>

    <!-- 分类数 -->
    <div class="bg-white rounded-xl shadow-sm p-6 border border-gray-100 hover:shadow-md transition-shadow">
        <div class="flex items-center">
            <div class="p-3 bg-green-100 rounded-lg">
                <svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z" />
                </svg>
            </div>
            <div class="ml-4">
                <p class="text-sm text-gray-500">分类总数</p>
                <p class="text-2xl font-bold text-gray-800">
                    <?php echo $stats['categories']; ?>
                </p>
            </div>
        </div>
    </div>

    <!-- 评论数 -->
    <div class="bg-white rounded-xl shadow-sm p-6 border border-gray-100 hover:shadow-md transition-shadow">
        <div class="flex items-center">
            <div class="p-3 bg-purple-100 rounded-lg">
                <svg class="w-6 h-6 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M7 8h10M7 12h4m1 8l-4-4H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-3l-4 4z" />
                </svg>
            </div>
            <div class="ml-4">
                <p class="text-sm text-gray-500">评论总数</p>
                <p class="text-2xl font-bold text-gray-800">
                    <?php echo $stats['comments']; ?>
                </p>
            </div>
        </div>
    </div>

    <!-- 待审核评论 -->
    <div class="bg-white rounded-xl shadow-sm p-6 border border-gray-100 hover:shadow-md transition-shadow">
        <div class="flex items-center">
            <div class="p-3 bg-orange-100 rounded-lg">
                <svg class="w-6 h-6 text-orange-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
            </div>
            <div class="ml-4">
                <p class="text-sm text-gray-500">待审核评论</p>
                <p class="text-2xl font-bold text-gray-800">
                    <?php echo $stats['pendingComments']; ?>
                </p>
            </div>
        </div>
    </div>
</div>

<!-- 最新内容 -->
<div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
    <!-- 最新文章 -->
    <div class="bg-white rounded-xl shadow-sm border border-gray-100">
        <div class="p-6 border-b border-gray-100">
            <div class="flex items-center justify-between">
                <h2 class="text-lg font-semibold text-gray-800">最新文章</h2>
                <a href="/admin/posts" class="text-blue-600 hover:text-blue-700 text-sm font-medium">查看全部 →</a>
            </div>
        </div>
        <div class="divide-y divide-gray-100">
            <?php if (empty($latestPosts)): ?>
                <div class="p-6 text-center text-gray-500">暂无文章</div>
            <?php else: ?>
                <?php foreach ($latestPosts as $post): ?>
                    <div class="p-4 hover:bg-gray-50 transition-colors">
                        <h3 class="font-medium text-gray-800 truncate">
                            <?php echo htmlspecialchars($post['title']); ?>
                        </h3>
                        <p class="text-sm text-gray-500 mt-1">
                            <?php echo date('Y-m-d H:i', strtotime($post['created_at'])); ?>
                        </p>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </div>

    <!-- 最新评论 -->
    <div class="bg-white rounded-xl shadow-sm border border-gray-100">
        <div class="p-6 border-b border-gray-100">
            <div class="flex items-center justify-between">
                <h2 class="text-lg font-semibold text-gray-800">最新评论</h2>
                <a href="/admin/comments" class="text-blue-600 hover:text-blue-700 text-sm font-medium">查看全部 →</a>
            </div>
        </div>
        <div class="divide-y divide-gray-100">
            <?php if (empty($latestComments)): ?>
                <div class="p-6 text-center text-gray-500">暂无评论</div>
            <?php else: ?>
                <?php foreach ($latestComments as $comment): ?>
                    <div class="p-4 hover:bg-gray-50 transition-colors">
                        <div class="flex items-start">
                            <div class="w-8 h-8 bg-gray-200 rounded-full flex items-center justify-center flex-shrink-0">
                                <span class="text-gray-600 text-sm font-medium">
                                    <?php echo mb_substr($comment['author_name'], 0, 1); ?>
                                </span>
                            </div>
                            <div class="ml-3 flex-1 min-w-0">
                                <p class="text-sm font-medium text-gray-800">
                                    <?php echo htmlspecialchars($comment['author_name']); ?>
                                </p>
                                <p class="text-sm text-gray-500 truncate">
                                    <?php echo htmlspecialchars(mb_substr($comment['content'], 0, 50)); ?>
                                </p>
                                <p class="text-xs text-gray-400 mt-1">评论于：
                                    <?php echo htmlspecialchars($comment['post_title'] ?? '未知文章'); ?>
                                </p>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </div>
</div>
