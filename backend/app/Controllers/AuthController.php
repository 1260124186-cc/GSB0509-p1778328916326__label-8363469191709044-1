<?php
/**
 * 认证控制器
 * 
 * 处理后台登录/登出功能
 */

namespace App\Controllers;

use App\Core\Controller;
use App\Models\User;

class AuthController extends Controller
{
    private User $userModel;

    public function __construct()
    {
        $this->userModel = new User();
    }

    /**
     * 显示登录页面
     */
    public function showLogin(): void
    {
        // 如果已登录，重定向到仪表盘
        if ($this->isLoggedIn()) {
            $this->redirect('/admin/dashboard');
        }

        $flash = $this->getFlash();
        $this->render('auth/login', ['flash' => $flash]);
    }

    /**
     * 处理登录请求
     */
    public function login(): void
    {
        $username = trim($this->getPost('username', ''));
        $password = $this->getPost('password', '');

        // 验证输入
        if (empty($username) || empty($password)) {
            $this->setFlash('error', '请输入用户名和密码');
            $this->redirect('/admin/login');
        }

        // 查找用户
        $user = $this->userModel->findByUsername($username);

        if (!$user || !$this->userModel->verifyPassword($password, $user['password'])) {
            $this->setFlash('error', '用户名或密码错误');
            $this->redirect('/admin/login');
        }

        // 检查用户角色
        if ($user['role'] !== 'admin') {
            $this->setFlash('error', '您没有管理员权限');
            $this->redirect('/admin/login');
        }

        // 登录成功，设置 Session
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['username'] = $user['username'];
        $_SESSION['role'] = $user['role'];

        $this->setFlash('success', '登录成功，欢迎回来！');
        $this->redirect('/admin/dashboard');
    }

    /**
     * 登出
     */
    public function logout(): void
    {
        session_destroy();
        $this->redirect('/admin/login');
    }

    /**
     * 检查是否已登录
     */
    public function isLoggedIn(): bool
    {
        return isset($_SESSION['user_id']);
    }

    /**
     * 要求登录（中间件）
     */
    public function requireLogin(): void
    {
        if (!$this->isLoggedIn()) {
            $this->setFlash('error', '请先登录');
            $this->redirect('/admin/login');
        }
    }
}
