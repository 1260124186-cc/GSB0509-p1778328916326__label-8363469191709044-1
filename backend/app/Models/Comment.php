<?php
/**
 * 评论模型
 */

namespace App\Models;

use App\Core\Model;
use App\Core\Database;

class Comment extends Model
{
    protected string $table = 'comments';

    /**
     * 获取文章的已审核评论
     */
    public function getByPost(int $postId): array
    {
        $sql = "SELECT * FROM comments 
                WHERE post_id = ? AND status = 'approved' 
                ORDER BY created_at DESC";

        return Database::query($sql, [$postId]);
    }

    /**
     * 获取所有评论（带文章标题）
     */
    public function getAllWithPost(int $page = 1, int $perPage = 10): array
    {
        $offset = ($page - 1) * $perPage;

        $sql = "SELECT c.*, p.title as post_title 
                FROM comments c 
                LEFT JOIN posts p ON c.post_id = p.id 
                ORDER BY c.created_at DESC 
                LIMIT ? OFFSET ?";

        $items = Database::query($sql, [$perPage, $offset]);
        $total = $this->count();

        return [
            'items' => $items,
            'total' => $total,
            'page' => $page,
            'perPage' => $perPage,
            'totalPages' => ceil($total / $perPage)
        ];
    }

    /**
     * 获取待审核评论数量
     */
    public function getPendingCount(): int
    {
        return $this->count(['status' => 'pending']);
    }

    /**
     * 审核评论
     */
    public function approve(int $id): bool
    {
        return $this->update($id, ['status' => 'approved']);
    }

    /**
     * 获取最新评论
     */
    public function getLatest(int $limit = 5): array
    {
        $sql = "SELECT c.*, p.title as post_title 
                FROM comments c 
                LEFT JOIN posts p ON c.post_id = p.id 
                ORDER BY c.created_at DESC 
                LIMIT ?";

        return Database::query($sql, [$limit]);
    }
}
