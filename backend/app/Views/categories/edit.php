<!-- 编辑分类页面 -->

<!-- 页面标题 -->
<div class="mb-8">
    <div class="flex items-center text-sm text-gray-500 mb-2">
        <a href="/admin/categories" class="hover:text-blue-600">分类管理</a>
        <svg class="w-4 h-4 mx-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
        </svg>
        <span>编辑分类</span>
    </div>
    <h1 class="text-2xl font-bold text-gray-800">编辑分类</h1>
</div>

<!-- 表单 -->
<form action="/admin/categories/<?php echo $category['id']; ?>/update" method="POST" class="max-w-lg" data-validate="required" novalidate>
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6 space-y-6">
        <div>
            <label for="name" class="block text-sm font-medium text-gray-700 mb-2">分类名称 <span
                    class="text-red-500">*</span></label>
            <input type="text" id="name" name="name" data-required="true" data-label="分类名称" value="<?php echo htmlspecialchars($category['name']); ?>"
                class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all outline-none"
                placeholder="请输入分类名称">
        </div>

        <div class="flex items-center space-x-4 pt-4 border-t border-gray-100">
            <button type="submit"
                class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-2 rounded-lg font-medium transition-colors">
                保存修改
            </button>
            <a href="/admin/categories" class="text-gray-600 hover:text-gray-800">取消</a>
        </div>
    </div>
</form>
