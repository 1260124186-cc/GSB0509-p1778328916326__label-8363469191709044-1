<!-- 编辑文章页面 -->

<!-- 页面标题 -->
<div class="mb-8">
    <div class="flex items-center text-sm text-gray-500 mb-2">
        <a href="/admin/posts" class="hover:text-blue-600">文章管理</a>
        <svg class="w-4 h-4 mx-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
        </svg>
        <span>编辑文章</span>
    </div>
    <h1 class="text-2xl font-bold text-gray-800">编辑文章</h1>
</div>

<!-- 表单 -->
<form action="/admin/posts/<?php echo $post['id']; ?>/update" method="POST" class="max-w-4xl" data-validate="required" novalidate>
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6 space-y-6">
        <!-- 标题 -->
        <div>
            <label for="title" class="block text-sm font-medium text-gray-700 mb-2">文章标题 <span
                    class="text-red-500">*</span></label>
            <input type="text" id="title" name="title" data-required="true" data-label="文章标题" value="<?php echo htmlspecialchars($post['title']); ?>"
                class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all outline-none"
                placeholder="请输入文章标题">
        </div>

        <!-- 分类 -->
        <div>
            <label for="category_id" class="block text-sm font-medium text-gray-700 mb-2">文章分类</label>
            <select id="category_id" name="category_id"
                class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all outline-none">
                <option value="">-- 选择分类 --</option>
                <?php foreach ($categories as $category): ?>
                    <option value="<?php echo $category['id']; ?>" <?php echo $post['category_id'] == $category['id'] ? 'selected' : ''; ?>>
                        <?php echo htmlspecialchars($category['name']); ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>

        <!-- 标签 -->
        <div>
            <label for="tags" class="block text-sm font-medium text-gray-700 mb-2">标签（可选）</label>
            <input type="text" id="tags" name="tags" value="<?php echo htmlspecialchars($post['tags'] ?? ''); ?>"
                class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all outline-none"
                placeholder="多个标签用英文逗号分隔，如：PHP, 后端, Docker">
        </div>

        <!-- 内容 -->
        <div>
            <label for="content" class="block text-sm font-medium text-gray-700 mb-2">文章内容 <span
                    class="text-red-500">*</span></label>
            <textarea id="content" name="content" rows="15" data-required="true" data-label="文章内容" data-tinymce="true"
                class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all outline-none"
                placeholder="请输入文章内容（支持 HTML）"><?php echo $post['content']; ?></textarea>
            <p class="mt-2 text-sm text-gray-500">支持 HTML 标签，如 &lt;h2&gt;、&lt;p&gt;、&lt;ul&gt; 等</p>
        </div>

        <!-- 状态 -->
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-2">发布状态</label>
            <div class="flex space-x-4">
                <label class="flex items-center">
                    <input type="radio" name="status" value="published" <?php echo $post['status'] === 'published' ? 'checked' : ''; ?> class="text-blue-600 focus:ring-blue-500">
                    <span class="ml-2 text-gray-700">已发布</span>
                </label>
                <label class="flex items-center">
                    <input type="radio" name="status" value="draft" <?php echo $post['status'] === 'draft' ? 'checked' : ''; ?> class="text-blue-600 focus:ring-blue-500">
                    <span class="ml-2 text-gray-700">草稿</span>
                </label>
            </div>
        </div>

        <!-- 按钮 -->
        <div class="flex items-center space-x-4 pt-4 border-t border-gray-100">
            <button type="submit"
                class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-2 rounded-lg font-medium transition-colors">
                保存修改
            </button>
            <a href="/admin/posts" class="text-gray-600 hover:text-gray-800">取消</a>
        </div>
    </div>
</form>

<script src="https://cdn.jsdelivr.net/npm/tinymce@6/tinymce.min.js"></script>
<script>
    tinymce.init({
        selector: '#content',
        height: 420,
        menubar: false,
        plugins: 'lists link table code',
        toolbar: 'undo redo | bold italic underline | blocks | alignleft aligncenter alignright | bullist numlist | link table | code'
    });
</script>
