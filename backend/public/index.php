<?php
/**
 * 后端入口文件
 *
 * 处理所有后台管理请求
 */

// 错误报告（开发环境）
error_reporting(E_ALL);
ini_set('display_errors', 0);
ini_set('log_errors', 1);

// 启动 Session
session_start();

// 自动加载类
spl_autoload_register(function ($class) {
    $class = str_replace('\\', '/', $class);
    $file = __DIR__ . '/../app/' . $class . '.php';

    // 移除 App/ 前缀
    $file = str_replace('/app/App/', '/app/', $file);

    if (file_exists($file)) {
        require_once $file;
    }
});

use App\Core\Router;
use App\Controllers\AuthController;
use App\Controllers\DashboardController;
use App\Controllers\PostController;
use App\Controllers\CategoryController;
use App\Controllers\CommentController;
use App\Controllers\UserController;
use App\Controllers\FavoriteController;

// 创建路由实例
$router = new Router();

// 认证控制器
$authController = new AuthController();

// ==================
// 认证路由（无需登录）
// ==================
$router->get('/admin/login', function () use ($authController) {
    $authController->showLogin();
});

$router->post('/admin/login', function () use ($authController) {
    $authController->login();
});

$router->get('/admin/logout', function () use ($authController) {
    $authController->logout();
});

// ==================
// 需要登录的路由
// ==================

// 仪表盘
$router->get('/admin/dashboard', function () use ($authController) {
    $authController->requireLogin();
    (new DashboardController())->index();
});

$router->get('/admin', function () use ($authController) {
    $authController->requireLogin();
    header('Location: /admin/dashboard');
    exit;
});

// 文章管理
$router->get('/admin/posts', function () use ($authController) {
    $authController->requireLogin();
    (new PostController())->index();
});

$router->get('/admin/posts/create', function () use ($authController) {
    $authController->requireLogin();
    (new PostController())->create();
});

$router->post('/admin/posts', function () use ($authController) {
    $authController->requireLogin();
    (new PostController())->store();
});

$router->get('/admin/posts/{id}/edit', function ($id) use ($authController) {
    $authController->requireLogin();
    (new PostController())->edit($id);
});

$router->post('/admin/posts/{id}/update', function ($id) use ($authController) {
    $authController->requireLogin();
    (new PostController())->update($id);
});

$router->post('/admin/posts/{id}/delete', function ($id) use ($authController) {
    $authController->requireLogin();
    (new PostController())->delete($id);
});

$router->post('/admin/posts/batch-delete', function () use ($authController) {
    $authController->requireLogin();
    (new PostController())->batchDelete();
});

// 分类管理
$router->get('/admin/categories', function () use ($authController) {
    $authController->requireLogin();
    (new CategoryController())->index();
});

$router->get('/admin/categories/create', function () use ($authController) {
    $authController->requireLogin();
    (new CategoryController())->create();
});

$router->post('/admin/categories', function () use ($authController) {
    $authController->requireLogin();
    (new CategoryController())->store();
});

$router->get('/admin/categories/{id}/edit', function ($id) use ($authController) {
    $authController->requireLogin();
    (new CategoryController())->edit($id);
});

$router->post('/admin/categories/{id}/update', function ($id) use ($authController) {
    $authController->requireLogin();
    (new CategoryController())->update($id);
});

$router->post('/admin/categories/{id}/delete', function ($id) use ($authController) {
    $authController->requireLogin();
    (new CategoryController())->delete($id);
});

// 评论管理
$router->get('/admin/comments', function () use ($authController) {
    $authController->requireLogin();
    (new CommentController())->index();
});

$router->post('/admin/comments/{id}/approve', function ($id) use ($authController) {
    $authController->requireLogin();
    (new CommentController())->approve($id);
});

$router->post('/admin/comments/{id}/delete', function ($id) use ($authController) {
    $authController->requireLogin();
    (new CommentController())->delete($id);
});

// 用户管理
$router->get('/admin/users', function () use ($authController) {
    $authController->requireLogin();
    (new UserController())->index();
});

$router->get('/admin/users/create', function () use ($authController) {
    $authController->requireLogin();
    (new UserController())->create();
});

$router->post('/admin/users', function () use ($authController) {
    $authController->requireLogin();
    (new UserController())->store();
});

$router->get('/admin/users/{id}/edit', function ($id) use ($authController) {
    $authController->requireLogin();
    (new UserController())->edit($id);
});

$router->post('/admin/users/{id}/update', function ($id) use ($authController) {
    $authController->requireLogin();
    (new UserController())->update($id);
});

$router->post('/admin/users/{id}/delete', function ($id) use ($authController) {
    $authController->requireLogin();
    (new UserController())->delete($id);
});

// ==================
// 收藏 API 路由
// ==================
$router->get('/api/favorites/check/{postId}', function ($postId) {
    header('Access-Control-Allow-Origin: *');
    header('Access-Control-Allow-Methods: GET, POST, OPTIONS');
    header('Access-Control-Allow-Headers: Content-Type');
    (new FavoriteController())->check($postId);
});

$router->post('/api/favorites/add', function () {
    header('Access-Control-Allow-Origin: *');
    header('Access-Control-Allow-Methods: GET, POST, OPTIONS');
    header('Access-Control-Allow-Headers: Content-Type');
    (new FavoriteController())->add();
});

$router->post('/api/favorites/remove', function () {
    header('Access-Control-Allow-Origin: *');
    header('Access-Control-Allow-Methods: GET, POST, OPTIONS');
    header('Access-Control-Allow-Headers: Content-Type');
    (new FavoriteController())->remove();
});

$router->post('/api/favorites/toggle', function () {
    header('Access-Control-Allow-Origin: *');
    header('Access-Control-Allow-Methods: GET, POST, OPTIONS');
    header('Access-Control-Allow-Headers: Content-Type');
    (new FavoriteController())->toggle();
});

$router->get('/api/favorites/list', function () {
    header('Access-Control-Allow-Origin: *');
    header('Access-Control-Allow-Methods: GET, POST, OPTIONS');
    header('Access-Control-Allow-Headers: Content-Type');
    (new FavoriteController())->list();
});

// 分发请求
$router->dispatch();
