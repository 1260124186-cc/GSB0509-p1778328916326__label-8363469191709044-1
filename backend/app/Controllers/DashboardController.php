<?php
/**
 * 仪表盘控制器
 * 
 * 后台首页统计信息
 */

namespace App\Controllers;

use App\Core\Controller;
use App\Models\Post;
use App\Models\Category;
use App\Models\Comment;
use App\Models\User;

class DashboardController extends Controller
{
    private Post $postModel;
    private Category $categoryModel;
    private Comment $commentModel;
    private User $userModel;

    public function __construct()
    {
        $this->postModel = new Post();
        $this->categoryModel = new Category();
        $this->commentModel = new Comment();
        $this->userModel = new User();
    }

    /**
     * 显示仪表盘
     */
    public function index(): void
    {
        // 统计数据
        $stats = [
            'posts' => $this->postModel->count(),
            'categories' => $this->categoryModel->count(),
            'comments' => $this->commentModel->count(),
            'users' => $this->userModel->count(),
            'pendingComments' => $this->commentModel->getPendingCount(),
        ];

        // 最新文章
        $latestPosts = $this->postModel->getLatest(5);

        // 最新评论
        $latestComments = $this->commentModel->getLatest(5);

        $flash = $this->getFlash();

        $this->renderWithLayout('dashboard/index', [
            'title' => '仪表盘',
            'stats' => $stats,
            'latestPosts' => $latestPosts,
            'latestComments' => $latestComments,
            'flash' => $flash
        ]);
    }
}
