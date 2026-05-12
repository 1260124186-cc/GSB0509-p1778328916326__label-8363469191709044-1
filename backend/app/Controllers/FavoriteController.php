<?php
/**
 * 收藏控制器
 *
 * 处理文章收藏相关的 API 请求
 */

namespace App\Controllers;

use App\Core\Controller;
use App\Models\Favorite;
use App\Models\Post;

class FavoriteController extends Controller
{
    private Favorite $favoriteModel;
    private Post $postModel;

    public function __construct()
    {
        $this->favoriteModel = new Favorite();
        $this->postModel = new Post();
    }

    /**
     * 检查是否已收藏
     */
    public function check(string $postId): void
    {
        $userId = $_SESSION['user_id'] ?? 0;

        if ($userId === 0) {
            $this->json([
                'success' => false,
                'message' => '请先登录',
                'favorited' => false
            ], 401);
            return;
        }

        $favorited = $this->favoriteModel->isFavorited($userId, (int)$postId);
        $count = $this->favoriteModel->getFavoriteCount((int)$postId);

        $this->json([
            'success' => true,
            'favorited' => $favorited,
            'count' => $count
        ]);
    }

    /**
     * 添加收藏
     */
    public function add(): void
    {
        $userId = $_SESSION['user_id'] ?? 0;

        if ($userId === 0) {
            $this->json([
                'success' => false,
                'message' => '请先登录'
            ], 401);
            return;
        }

        $postId = (int)$this->getPost('post_id', 0);

        if ($postId <= 0) {
            $this->json([
                'success' => false,
                'message' => '文章ID无效'
            ], 400);
            return;
        }

        $post = $this->postModel->find($postId);
        if (!$post) {
            $this->json([
                'success' => false,
                'message' => '文章不存在'
            ], 404);
            return;
        }

        $result = $this->favoriteModel->addFavorite($userId, $postId);
        $count = $this->favoriteModel->getFavoriteCount($postId);

        if ($result) {
            $this->json([
                'success' => true,
                'message' => '收藏成功',
                'favorited' => true,
                'count' => $count
            ]);
        } else {
            $this->json([
                'success' => false,
                'message' => '已收藏过该文章',
                'favorited' => true,
                'count' => $count
            ]);
        }
    }

    /**
     * 取消收藏
     */
    public function remove(): void
    {
        $userId = $_SESSION['user_id'] ?? 0;

        if ($userId === 0) {
            $this->json([
                'success' => false,
                'message' => '请先登录'
            ], 401);
            return;
        }

        $postId = (int)$this->getPost('post_id', 0);

        if ($postId <= 0) {
            $this->json([
                'success' => false,
                'message' => '文章ID无效'
            ], 400);
            return;
        }

        $result = $this->favoriteModel->removeFavorite($userId, $postId);
        $count = $this->favoriteModel->getFavoriteCount($postId);

        if ($result) {
            $this->json([
                'success' => true,
                'message' => '已取消收藏',
                'favorited' => false,
                'count' => $count
            ]);
        } else {
            $this->json([
                'success' => false,
                'message' => '未收藏该文章',
                'favorited' => false,
                'count' => $count
            ]);
        }
    }

    /**
     * 切换收藏状态
     */
    public function toggle(): void
    {
        $userId = $_SESSION['user_id'] ?? 0;

        if ($userId === 0) {
            $this->json([
                'success' => false,
                'message' => '请先登录'
            ], 401);
            return;
        }

        $postId = (int)$this->getPost('post_id', 0);

        if ($postId <= 0) {
            $this->json([
                'success' => false,
                'message' => '文章ID无效'
            ], 400);
            return;
        }

        $post = $this->postModel->find($postId);
        if (!$post) {
            $this->json([
                'success' => false,
                'message' => '文章不存在'
            ], 404);
            return;
        }

        $isFavorited = $this->favoriteModel->isFavorited($userId, $postId);

        if ($isFavorited) {
            $this->favoriteModel->removeFavorite($userId, $postId);
            $favorited = false;
            $message = '已取消收藏';
        } else {
            $this->favoriteModel->addFavorite($userId, $postId);
            $favorited = true;
            $message = '收藏成功';
        }

        $count = $this->favoriteModel->getFavoriteCount($postId);

        $this->json([
            'success' => true,
            'message' => $message,
            'favorited' => $favorited,
            'count' => $count
        ]);
    }

    /**
     * 获取用户收藏列表
     */
    public function list(): void
    {
        $userId = $_SESSION['user_id'] ?? 0;

        if ($userId === 0) {
            $this->json([
                'success' => false,
                'message' => '请先登录'
            ], 401);
            return;
        }

        $page = (int)$this->getQuery('page', 1);
        $perPage = (int)$this->getQuery('per_page', 10);

        $favorites = $this->favoriteModel->getUserFavorites($userId, $page, $perPage);

        $this->json([
            'success' => true,
            'data' => $favorites
        ]);
    }
}
