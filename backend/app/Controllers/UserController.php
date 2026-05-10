<?php
/**
 * 用户控制器
 * 
 * 后台用户管理
 */

namespace App\Controllers;

use App\Core\Controller;
use App\Models\User;

class UserController extends Controller
{
    private User $userModel;

    public function __construct()
    {
        $this->userModel = new User();
    }

    /**
     * 用户列表
     */
    public function index(): void
    {
        $page = (int) ($this->getQuery('page') ?? 1);
        $users = $this->userModel->getPaged($page, 8);
        $flash = $this->getFlash();

        $this->renderWithLayout('users/index', [
            'title' => '用户管理',
            'users' => $users,
            'flash' => $flash
        ]);
    }

    /**
     * 创建用户表单
     */
    public function create(): void
    {
        $this->renderWithLayout('users/create', [
            'title' => '新建用户'
        ]);
    }

    /**
     * 存储用户
     */
    public function store(): void
    {
        $username = trim($this->getPost('username', ''));
        $email = trim($this->getPost('email', ''));
        $password = $this->getPost('password', '');
        $role = $this->getPost('role', 'user');

        // 验证
        if (empty($username) || empty($email) || empty($password)) {
            $this->setFlash('error', '请填写所有必填字段');
            $this->redirect('/admin/users/create');
        }

        // 检查用户名是否已存在
        if ($this->userModel->findByUsername($username)) {
            $this->setFlash('error', '用户名已存在');
            $this->redirect('/admin/users/create');
        }

        $this->userModel->createUser([
            'username' => $username,
            'email' => $email,
            'password' => $password,
            'role' => $role
        ]);

        $this->setFlash('success', '用户创建成功');
        $this->redirect('/admin/users');
    }

    /**
     * 编辑用户表单
     */
    public function edit(string $id): void
    {
        $user = $this->userModel->find((int) $id);

        if (!$user) {
            $this->setFlash('error', '用户不存在');
            $this->redirect('/admin/users');
        }

        $this->renderWithLayout('users/edit', [
            'title' => '编辑用户',
            'user' => $user
        ]);
    }

    /**
     * 更新用户
     */
    public function update(string $id): void
    {
        $userId = (int) $id;
        $user = $this->userModel->find($userId);

        if (!$user) {
            $this->setFlash('error', '用户不存在');
            $this->redirect('/admin/users');
        }

        $username = trim($this->getPost('username', ''));
        $email = trim($this->getPost('email', ''));
        $role = $this->getPost('role', 'user');
        $password = $this->getPost('password', '');

        if (empty($username) || empty($email)) {
            $this->setFlash('error', '用户名和邮箱不能为空');
            $this->redirect('/admin/users/' . $userId . '/edit');
        }

        // 检查用户名是否与其他用户重复
        $existing = $this->userModel->findByUsername($username);
        if ($existing && $existing['id'] != $userId) {
            $this->setFlash('error', '用户名已存在');
            $this->redirect('/admin/users/' . $userId . '/edit');
        }

        $data = [
            'username' => $username,
            'email' => $email,
            'role' => $role
        ];

        // 管理员不能被降级为普通用户
        if ($user['role'] === 'admin') {
            $data['role'] = 'admin';
        }

        $this->userModel->update($userId, $data);

        // 如果提供了新密码，则更新密码
        if (!empty($password)) {
            $this->userModel->updatePassword($userId, $password);
        }

        $this->setFlash('success', '用户更新成功');
        $this->redirect('/admin/users');
    }

    /**
     * 删除用户
     */
    public function delete(string $id): void
    {
        $userId = (int) $id;

        // 不能删除自己
        if ($userId == $_SESSION['user_id']) {
            $this->setFlash('error', '不能删除自己');
            $this->redirect('/admin/users');
        }

        $user = $this->userModel->find($userId);

        if (!$user) {
            $this->setFlash('error', '用户不存在');
            $this->redirect('/admin/users');
        }

        $this->userModel->delete($userId);
        $this->setFlash('success', '用户删除成功');
        $this->redirect('/admin/users');
    }
}
