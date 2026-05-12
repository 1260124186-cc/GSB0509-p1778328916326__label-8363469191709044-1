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
        return ($result['count'] ?? 0) > 0;
    }

    /**
     * 添加收藏
     */
    public function addFavorite(int $userId, int $postId): bool
    {
        try {
            $sql = "INSERT IGNORE INTO {$this->table} (user_id, post_id) VALUES (?, ?)";
            return Database::execute($sql, [$userId, $postId]) > 0;
        } catch (\Exception $e) {
            return false;
        }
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
     * 获取用户的收藏列表
     */
    public function getUserFavorites(int $userId, int $page = 1, int $perPage = 10): array
    {
        $offset = ($page - 1) * $perPage;

        $sql = "SELECT f.*, p.title, p.excerpt, p.created_at as post_created_at, p.category_id,
                       c.name as category_name, u.username as author_name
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
            'totalPages' => ceil($total / $perPage)
        ];
    }

    /**
     * 获取文章收藏数
     */
    public function getFavoriteCount(int $postId): int
    {
        $sql = "SELECT COUNT(*) as count FROM {$this->table} WHERE post_id = ?";
        $result = Database::queryOne($sql, [$postId]);
        return (int) ($result['count'] ?? 0);
    }
}
