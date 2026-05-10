<!-- 文章列表页面 -->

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
        <h1 class="text-2xl font-bold text-gray-800">文章管理</h1>
    </div>
    <div class="flex items-center gap-3">
        <button type="submit" form="bulkDeleteForm" id="bulkDeleteBtn"
            class="bg-red-600 hover:bg-red-700 text-white px-4 py-2 rounded-lg font-medium transition-colors disabled:opacity-50 disabled:cursor-not-allowed"
            disabled>
            批量删除
        </button>
        <a href="/admin/posts/create"
            class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg font-medium transition-colors inline-flex items-center">
            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
            </svg>
            新建文章
        </a>
    </div>
</div>

<!-- 文章列表 -->
<div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
    <div class="overflow-x-auto">
        <form id="bulkDeleteForm" action="/admin/posts/batch-delete" method="POST"
            onsubmit="return confirmDelete(this, '选中的文章')">
            <table class="w-full">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-6 py-4 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">
                        <input type="checkbox" id="selectAll"
                            class="rounded border-gray-300 text-blue-600 focus:ring-blue-500">
                    </th>
                    <th class="px-6 py-4 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">ID</th>
                    <th class="px-6 py-4 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">标题</th>
                    <th class="px-6 py-4 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">分类</th>
                    <th class="px-6 py-4 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">作者</th>
                    <th class="px-6 py-4 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">状态</th>
                    <th class="px-6 py-4 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">发布时间
                    </th>
                    <th class="px-6 py-4 text-right text-xs font-semibold text-gray-500 uppercase tracking-wider">操作
                    </th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                <?php if (empty($posts['items'])): ?>
                    <tr>
                        <td colspan="8" class="px-6 py-12 text-center text-gray-500">
                            <svg class="w-12 h-12 mx-auto text-gray-300 mb-4" fill="none" stroke="currentColor"
                                viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                            </svg>
                            暂无文章，点击上方按钮创建第一篇文章
                        </td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($posts['items'] as $post): ?>
                        <tr class="hover:bg-gray-50 transition-colors">
                            <td class="px-6 py-4 whitespace-nowrap">
                                <input type="checkbox" name="ids[]" value="<?php echo $post['id']; ?>"
                                    class="post-checkbox rounded border-gray-300 text-blue-600 focus:ring-blue-500">
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                <?php echo $post['id']; ?>
                            </td>
                            <td class="px-6 py-4">
                                <div class="text-sm font-medium text-gray-800 max-w-xs truncate">
                                    <?php echo htmlspecialchars($post['title']); ?>
                                </div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <?php if ($post['category_name']): ?>
                                    <span
                                        class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-blue-100 text-blue-800">
                                        <?php echo htmlspecialchars($post['category_name']); ?>
                                    </span>
                                <?php else: ?>
                                    <span class="text-gray-400 text-sm">未分类</span>
                                <?php endif; ?>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                <?php echo htmlspecialchars($post['author_name']); ?>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <?php if ($post['status'] === 'published'): ?>
                                    <span
                                        class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800">
                                        已发布
                                    </span>
                                <?php else: ?>
                                    <span
                                        class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-gray-100 text-gray-800">
                                        草稿
                                    </span>
                                <?php endif; ?>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                <?php echo date('Y-m-d H:i', strtotime($post['created_at'])); ?>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-right text-sm">
                                <a href="/admin/posts/<?php echo $post['id']; ?>/edit"
                                    class="text-blue-600 hover:text-blue-800 mr-4">编辑</a>
                                <form action="/admin/posts/<?php echo $post['id']; ?>/delete" method="POST" class="inline"
                                    onsubmit="return confirmDelete(this, '<?php echo htmlspecialchars($post['title']); ?>')">
                                    <button type="submit" class="text-red-600 hover:text-red-800">删除</button>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
            </table>
        </form>
    </div>

    <!-- 分页 -->
<?php if ($posts['totalPages'] > 1): ?>
    <div class="px-6 py-4 border-t border-gray-100 flex items-center justify-between">
            <div class="text-sm text-gray-500">
                第
                <?php echo $posts['page']; ?> 页，共
                <?php echo $posts['totalPages']; ?> 页
            </div>
            <div class="flex space-x-2">
                <?php if ($posts['page'] > 1): ?>
                    <a href="?page=<?php echo $posts['page'] - 1; ?>"
                        class="px-3 py-1 border border-gray-300 rounded text-sm hover:bg-gray-50">上一页</a>
                <?php endif; ?>
                <?php if ($posts['page'] < $posts['totalPages']): ?>
                    <a href="?page=<?php echo $posts['page'] + 1; ?>"
                        class="px-3 py-1 border border-gray-300 rounded text-sm hover:bg-gray-50">下一页</a>
                <?php endif; ?>
            </div>
    </div>
<?php endif; ?>
</div>

<script>
    const selectAll = document.getElementById('selectAll');
    const checkboxes = Array.from(document.querySelectorAll('.post-checkbox'));
    const bulkDeleteBtn = document.getElementById('bulkDeleteBtn');

    function updateBulkState() {
        const checkedCount = checkboxes.filter(cb => cb.checked).length;
        bulkDeleteBtn.disabled = checkedCount === 0;
        if (selectAll) {
            selectAll.checked = checkedCount > 0 && checkedCount === checkboxes.length;
            selectAll.indeterminate = checkedCount > 0 && checkedCount < checkboxes.length;
        }
    }

    if (selectAll) {
        selectAll.addEventListener('change', () => {
            checkboxes.forEach(cb => {
                cb.checked = selectAll.checked;
            });
            updateBulkState();
        });
    }

    checkboxes.forEach(cb => {
        cb.addEventListener('change', updateBulkState);
    });

    document.getElementById('bulkDeleteForm').addEventListener('submit', (e) => {
        if (checkboxes.filter(cb => cb.checked).length === 0) {
            e.preventDefault();
            if (typeof showToast === 'function') {
                showToast('请先选择要删除的文章', 'error');
            }
        }
    });
</script>
