<?php
/**
 * 收藏控制器
 *
 * 提供收藏相关的 API 接口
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
     * 切换收藏状态（添加/取消收藏）
     * POST /api/favorites/toggle
     */
    public function toggle(): void
    {
        header('Content-Type: application/json; charset=utf-8');

        $userId = (int) ($this->getPost('user_id', 0));
        $postId = (int) ($this->getPost('post_id', 0));

        if ($userId <= 0 || $postId <= 0) {
            $this->json(['success' => false, 'message' => '参数错误'], 400);
            return;
        }

        $post = $this->postModel->find($postId);
        if (!$post) {
            $this->json(['success' => false, 'message' => '文章不存在'], 404);
            return;
        }

        $result = $this->favoriteModel->toggleFavorite($userId, $postId);

        $this->json([
            'success' => true,
            'favorited' => $result['favorited'],
            'message' => $result['favorited'] ? '收藏成功' : '已取消收藏'
        ]);
    }

    /**
     * 检查是否已收藏
     * GET /api/favorites/check
     */
    public function check(): void
    {
        header('Content-Type: application/json; charset=utf-8');

        $userId = (int) ($this->getQuery('user_id', 0));
        $postId = (int) ($this->getQuery('post_id', 0));

        if ($userId <= 0 || $postId <= 0) {
            $this->json(['success' => false, 'message' => '参数错误'], 400);
            return;
        }

        $favorited = $this->favoriteModel->isFavorited($userId, $postId);

        $this->json([
            'success' => true,
            'favorited' => $favorited
        ]);
    }

    /**
     * 获取用户收藏列表
     * GET /api/favorites/list
     */
    public function list(): void
    {
        header('Content-Type: application/json; charset=utf-8');

        $userId = (int) ($this->getQuery('user_id', 0));
        $page = (int) ($this->getQuery('page', 1));
        $perPage = (int) ($this->getQuery('per_page', 10));

        if ($userId <= 0) {
            $this->json(['success' => false, 'message' => '参数错误'], 400);
            return;
        }

        $favorites = $this->favoriteModel->getUserFavorites($userId, $page, $perPage);

        $this->json([
            'success' => true,
            'data' => $favorites
        ]);
    }
}
