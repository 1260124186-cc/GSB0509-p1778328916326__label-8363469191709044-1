<?php
/**
 * 收藏模型
 */

namespace App\Models;

use App\Core\Model;
use App\Core\Database;

class Favorite extends Model
{
    protected string $table = 'favorites';

    /**
     * 检查用户是否已收藏某篇文章
     */
    public function isFavorited(int $userId, int $postId): bool
    {
        $sql = "SELECT COUNT(*) as count FROM {$this->table} WHERE user_id = ? AND post_id = ?";
        $result = Database::queryOne($sql, [$userId, $postId]);
        return (int) ($result['count'] ?? 0) > 0;
    }

    /**
     * 添加收藏
     */
    public function addFavorite(int $userId, int $postId): bool
    {
        if ($this->isFavorited($userId, $postId)) {
            return true;
        }
        $sql = "INSERT INTO {$this->table} (user_id, post_id) VALUES (?, ?)";
        return Database::execute($sql, [$userId, $postId]) > 0;
    }

    /**
     * 取消收藏
     */
    public function removeFavorite(int $userId, int $postId): bool
    {
        $sql = "DELETE FROM {$this->table} WHERE user_id = ? AND post_id = ?";
        return Database::execute($sql, [$userId, $postId]) > 0;
    }

    /**
     * 切换收藏状态
     */
    public function toggleFavorite(int $userId, int $postId): array
    {
        if ($this->isFavorited($userId, $postId)) {
            $this->removeFavorite($userId, $postId);
            return ['favorited' => false];
        } else {
            $this->addFavorite($userId, $postId);
            return ['favorited' => true];
        }
    }

    /**
     * 获取用户收藏的文章列表（分页）
     */
    public function getUserFavorites(int $userId, int $page = 1, int $perPage = 10): array
    {
        $offset = ($page - 1) * $perPage;

        $sql = "SELECT p.*, c.name as category_name, u.username as author_name, f.created_at as favorited_at
                FROM {$this->table} f
                LEFT JOIN posts p ON f.post_id = p.id
                LEFT JOIN categories c ON p.category_id = c.id
                LEFT JOIN users u ON p.user_id = u.id
                WHERE f.user_id = ? AND p.status = 'published'
                ORDER BY f.created_at DESC
                LIMIT ? OFFSET ?";

        $items = Database::query($sql, [$userId, $perPage, $offset]);

        $countSql = "SELECT COUNT(*) as count FROM {$this->table} f
                     LEFT JOIN posts p ON f.post_id = p.id
                     WHERE f.user_id = ? AND p.status = 'published'";
        $total = (int) Database::queryOne($countSql, [$userId])['count'];

        return [
            'items' => $items,
            'total' => $total,
            'page' => $page,
            'perPage' => $perPage,
            'totalPages' => $total > 0 ? (int) ceil($total / $perPage) : 0
        ];
    }

    /**
     * 获取用户收藏数量
     */
    public function getUserFavoriteCount(int $userId): int
    {
        $sql = "SELECT COUNT(*) as count FROM {$this->table} f
                 LEFT JOIN posts p ON f.post_id = p.id
                 WHERE f.user_id = ? AND p.status = 'published'";
        $result = Database::queryOne($sql, [$userId]);
        return (int) ($result['count'] ?? 0);
    }
}
