<!-- 编辑用户页面 -->

<!-- 页面标题 -->
<div class="mb-8">
    <div class="flex items-center text-sm text-gray-500 mb-2">
        <a href="/admin/users" class="hover:text-blue-600">用户管理</a>
        <svg class="w-4 h-4 mx-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
        </svg>
        <span>编辑用户</span>
    </div>
    <h1 class="text-2xl font-bold text-gray-800">编辑用户</h1>
</div>

<!-- 表单 -->
<form action="/admin/users/<?php echo $user['id']; ?>/update" method="POST" class="max-w-lg" data-validate="required" novalidate>
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6 space-y-6">
        <div>
            <label for="username" class="block text-sm font-medium text-gray-700 mb-2">用户名 <span
                    class="text-red-500">*</span></label>
            <input type="text" id="username" name="username" data-required="true" data-label="用户名"
                value="<?php echo htmlspecialchars($user['username']); ?>"
                class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all outline-none"
                placeholder="请输入用户名">
        </div>

        <div>
            <label for="email" class="block text-sm font-medium text-gray-700 mb-2">邮箱 <span
                    class="text-red-500">*</span></label>
            <input type="email" id="email" name="email" data-required="true" data-label="邮箱" data-type="email" value="<?php echo htmlspecialchars($user['email']); ?>"
                class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all outline-none"
                placeholder="请输入邮箱">
        </div>

        <div>
            <label for="password" class="block text-sm font-medium text-gray-700 mb-2">新密码</label>
            <input type="password" id="password" name="password"
                class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all outline-none"
                placeholder="留空则不修改密码">
            <p class="mt-2 text-sm text-gray-500">如不需要修改密码，请留空</p>
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-700 mb-2">角色</label>
            <div class="flex space-x-4">
                <label class="flex items-center">
                    <input type="radio" name="role" value="admin" <?php echo $user['role'] === 'admin' ? 'checked' : ''; ?> class="text-blue-600 focus:ring-blue-500">
                    <span class="ml-2 text-gray-700">管理员</span>
                </label>
                <label class="flex items-center">
                    <input type="radio" name="role" value="user" <?php echo $user['role'] === 'user' ? 'checked' : ''; ?>
                    class="text-blue-600 focus:ring-blue-500">
                    <span class="ml-2 text-gray-700">普通用户</span>
                </label>
            </div>
        </div>

        <div class="flex items-center space-x-4 pt-4 border-t border-gray-100">
            <button type="submit"
                class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-2 rounded-lg font-medium transition-colors">
                保存修改
            </button>
            <a href="/admin/users" class="text-gray-600 hover:text-gray-800">取消</a>
        </div>
    </div>
</form>
