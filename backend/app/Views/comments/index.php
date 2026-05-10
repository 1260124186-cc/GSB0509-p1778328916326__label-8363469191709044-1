<!-- 评论列表页面 -->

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
    <h1 class="text-2xl font-bold text-gray-800">评论管理</h1>
</div>

<!-- 评论列表 -->
<div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full">
        <thead class="bg-gray-50">
            <tr>
                <th class="px-6 py-4 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">评论者</th>
                <th class="px-6 py-4 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">内容</th>
                <th class="px-6 py-4 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">所属文章</th>
                <th class="px-6 py-4 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">状态</th>
                <th class="px-6 py-4 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">时间</th>
                <th class="px-6 py-4 text-right text-xs font-semibold text-gray-500 uppercase tracking-wider">操作</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-100">
            <?php if (empty($comments['items'])): ?>
                <tr>
                    <td colspan="6" class="px-6 py-12 text-center text-gray-500">
                        <svg class="w-12 h-12 mx-auto text-gray-300 mb-4" fill="none" stroke="currentColor"
                            viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M7 8h10M7 12h4m1 8l-4-4H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-3l-4 4z" />
                        </svg>
                        暂无评论
                    </td>
                </tr>
            <?php else: ?>
                <?php foreach ($comments['items'] as $comment): ?>
                    <tr class="hover:bg-gray-50 transition-colors">
                        <td class="px-6 py-4">
                            <div class="flex items-center">
                                <div class="w-8 h-8 bg-gray-200 rounded-full flex items-center justify-center flex-shrink-0">
                                    <span class="text-gray-600 text-sm font-medium">
                                        <?php echo mb_substr($comment['author_name'], 0, 1); ?>
                                    </span>
                                </div>
                                <div class="ml-3">
                                    <p class="text-sm font-medium text-gray-800">
                                        <?php echo htmlspecialchars($comment['author_name']); ?>
                                    </p>
                                    <p class="text-xs text-gray-500">
                                        <?php echo htmlspecialchars($comment['author_email']); ?>
                                    </p>
                                </div>
                            </div>
                        </td>
                        <td class="px-6 py-4">
                            <p class="text-sm text-gray-700 max-w-xs truncate">
                                <?php echo htmlspecialchars($comment['content']); ?>
                            </p>
                        </td>
                        <td class="px-6 py-4">
                            <p class="text-sm text-gray-500 max-w-xs truncate">
                                <?php echo htmlspecialchars($comment['post_title'] ?? '未知文章'); ?>
                            </p>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <?php if ($comment['status'] === 'approved'): ?>
                                <span
                                    class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800">
                                    已审核
                                </span>
                            <?php else: ?>
                                <span
                                    class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-yellow-100 text-yellow-800">
                                    待审核
                                </span>
                            <?php endif; ?>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                            <?php echo date('Y-m-d H:i', strtotime($comment['created_at'])); ?>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-right text-sm">
                            <?php if ($comment['status'] === 'pending'): ?>
                                <form action="/admin/comments/<?php echo $comment['id']; ?>/approve" method="POST" class="inline">
                                    <button type="submit" class="text-green-600 hover:text-green-800 mr-4">通过</button>
                                </form>
                            <?php endif; ?>
            <form action="/admin/comments/<?php echo $comment['id']; ?>/delete" method="POST" class="inline"
                onsubmit="return confirmDelete(this, '这条评论')">
                <button type="submit" class="text-red-600 hover:text-red-800">删除</button>
            </form>
                        </td>
                    </tr>
                <?php endforeach; ?>
            <?php endif; ?>
        </tbody>
        </table>
    </div>

    <!-- 分页 -->
    <?php if ($comments['totalPages'] > 1): ?>
        <div class="px-6 py-4 border-t border-gray-100 flex items-center justify-between">
            <div class="text-sm text-gray-500">
                第
                <?php echo $comments['page']; ?> 页，共
                <?php echo $comments['totalPages']; ?> 页
            </div>
            <div class="flex space-x-2">
                <?php if ($comments['page'] > 1): ?>
                    <a href="?page=<?php echo $comments['page'] - 1; ?>"
                        class="px-3 py-1 border border-gray-300 rounded text-sm hover:bg-gray-50">上一页</a>
                <?php endif; ?>
                <?php if ($comments['page'] < $comments['totalPages']): ?>
                    <a href="?page=<?php echo $comments['page'] + 1; ?>"
                        class="px-3 py-1 border border-gray-300 rounded text-sm hover:bg-gray-50">下一页</a>
                <?php endif; ?>
            </div>
        </div>
    <?php endif; ?>
</div>
