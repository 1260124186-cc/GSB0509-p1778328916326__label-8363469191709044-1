<!-- 用户列表页面 -->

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
<div class="flex items-center justify-between mb-8">
    <div>
        <h1 class="text-2xl font-bold text-gray-800">用户管理</h1>
    </div>
    <a href="/admin/users/create"
        class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg font-medium transition-colors inline-flex items-center">
        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
        </svg>
        新建用户
    </a>
</div>

<!-- 用户列表 -->
<div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full">
        <thead class="bg-gray-50">
            <tr>
                <th class="px-6 py-4 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">ID</th>
                <th class="px-6 py-4 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">用户名</th>
                <th class="px-6 py-4 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">邮箱</th>
                <th class="px-6 py-4 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">角色</th>
                <th class="px-6 py-4 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">创建时间</th>
                <th class="px-6 py-4 text-right text-xs font-semibold text-gray-500 uppercase tracking-wider">操作</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-100">
            <?php if (empty($users['items'])): ?>
                <tr>
                    <td colspan="6" class="px-6 py-12 text-center text-gray-500">
                        暂无用户
                    </td>
                </tr>
            <?php else: ?>
                <?php foreach ($users['items'] as $user): ?>
                    <tr class="hover:bg-gray-50 transition-colors">
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                            <?php echo $user['id']; ?>
                        </td>
                        <td class="px-6 py-4">
                            <div class="flex items-center">
                                <div class="w-8 h-8 bg-blue-100 rounded-full flex items-center justify-center">
                                    <span class="text-blue-600 text-sm font-medium">
                                        <?php echo mb_substr($user['username'], 0, 1); ?>
                                    </span>
                                </div>
                                <span class="ml-3 text-sm font-medium text-gray-800">
                                    <?php echo htmlspecialchars($user['username']); ?>
                                </span>
                            </div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                            <?php echo htmlspecialchars($user['email']); ?>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <?php if ($user['role'] === 'admin'): ?>
                                <span
                                    class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-purple-100 text-purple-800">
                                    管理员
                                </span>
                            <?php else: ?>
                                <span
                                    class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-gray-100 text-gray-800">
                                    普通用户
                                </span>
                            <?php endif; ?>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                            <?php echo date('Y-m-d H:i', strtotime($user['created_at'])); ?>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-right text-sm">
                            <a href="/admin/users/<?php echo $user['id']; ?>/edit"
                                class="text-blue-600 hover:text-blue-800 mr-4">编辑</a>
                            <?php if ($user['id'] != $_SESSION['user_id']): ?>
                                <form action="/admin/users/<?php echo $user['id']; ?>/delete" method="POST" class="inline"
                                    onsubmit="return confirmDelete(this, '<?php echo htmlspecialchars($user['username']); ?>')">
                                    <button type="submit" class="text-red-600 hover:text-red-800">删除</button>
                                </form>
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
            <?php endif; ?>
        </tbody>
    </table>
</div>

<?php if ($users['totalPages'] > 1): ?>
    <div class="px-6 py-4 border-t border-gray-100 flex items-center justify-between">
        <div class="text-sm text-gray-500">
            第
            <?php echo $users['page']; ?> 页，共
            <?php echo $users['totalPages']; ?> 页
        </div>
        <div class="flex space-x-2">
            <?php if ($users['page'] > 1): ?>
                <a href="?page=<?php echo $users['page'] - 1; ?>"
                    class="px-3 py-1 border border-gray-300 rounded text-sm hover:bg-gray-50">上一页</a>
            <?php endif; ?>
            <?php if ($users['page'] < $users['totalPages']): ?>
                <a href="?page=<?php echo $users['page'] + 1; ?>"
                    class="px-3 py-1 border border-gray-300 rounded text-sm hover:bg-gray-50">下一页</a>
            <?php endif; ?>
        </div>
    </div>
<?php endif; ?>
</div>
