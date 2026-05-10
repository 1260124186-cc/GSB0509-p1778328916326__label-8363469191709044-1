<?php
/**
 * 文章模型
 */

namespace App\Models;

use App\Core\Model;
use App\Core\Database;

class Post extends Model
{
    protected string $table = 'posts';

    /**
     * 获取所有已发布文章（带分类和作者信息）
     */
    public function getPublished(int $page = 1, int $perPage = 10): array
    {
        $offset = ($page - 1) * $perPage;

        $sql = "SELECT p.*, c.name as category_name, u.username as author_name 
                FROM posts p 
                LEFT JOIN categories c ON p.category_id = c.id 
                LEFT JOIN users u ON p.user_id = u.id 
                WHERE p.status = 'published' 
                ORDER BY p.created_at DESC 
                LIMIT ? OFFSET ?";

        $items = Database::query($sql, [$perPage, $offset]);

        $countSql = "SELECT COUNT(*) as count FROM posts WHERE status = 'published'";
        $total = (int) Database::queryOne($countSql)['count'];

        return [
            'items' => $items,
            'total' => $total,
            'page' => $page,
            'perPage' => $perPage,
            'totalPages' => ceil($total / $perPage)
        ];
    }

    /**
     * 获取单篇文章详情（带分类和作者信息）
     */
    public function getDetail(int $id): ?array
    {
        $sql = "SELECT p.*, c.name as category_name, u.username as author_name 
                FROM posts p 
                LEFT JOIN categories c ON p.category_id = c.id 
                LEFT JOIN users u ON p.user_id = u.id 
                WHERE p.id = ?";

        return Database::queryOne($sql, [$id]);
    }

    /**
     * 根据分类获取文章
     */
    public function getByCategory(int $categoryId, int $page = 1, int $perPage = 10): array
    {
        $offset = ($page - 1) * $perPage;

        $sql = "SELECT p.*, c.name as category_name, u.username as author_name 
                FROM posts p 
                LEFT JOIN categories c ON p.category_id = c.id 
                LEFT JOIN users u ON p.user_id = u.id 
                WHERE p.category_id = ? AND p.status = 'published' 
                ORDER BY p.created_at DESC 
                LIMIT ? OFFSET ?";

        $items = Database::query($sql, [$categoryId, $perPage, $offset]);

        $countSql = "SELECT COUNT(*) as count FROM posts WHERE category_id = ? AND status = 'published'";
        $total = (int) Database::queryOne($countSql, [$categoryId])['count'];

        return [
            'items' => $items,
            'total' => $total,
            'page' => $page,
            'perPage' => $perPage,
            'totalPages' => ceil($total / $perPage)
        ];
    }

    /**
     * 搜索文章
     */
    public function search(string $keyword, int $page = 1, int $perPage = 10): array
    {
        $offset = ($page - 1) * $perPage;
        $like = "%$keyword%";

        $sql = "SELECT p.*, c.name as category_name, u.username as author_name 
                FROM posts p 
                LEFT JOIN categories c ON p.category_id = c.id 
                LEFT JOIN users u ON p.user_id = u.id 
                WHERE p.status = 'published' AND (p.title LIKE ? OR p.content LIKE ?) 
                ORDER BY p.created_at DESC 
                LIMIT ? OFFSET ?";

        $items = Database::query($sql, [$like, $like, $perPage, $offset]);

        $countSql = "SELECT COUNT(*) as count FROM posts WHERE status = 'published' AND (title LIKE ? OR content LIKE ?)";
        $total = (int) Database::queryOne($countSql, [$like, $like])['count'];

        return [
            'items' => $items,
            'total' => $total,
            'page' => $page,
            'perPage' => $perPage,
            'totalPages' => ceil($total / $perPage)
        ];
    }

    /**
     * 获取所有文章（后台管理用）
     */
    public function getAllWithDetails(int $page = 1, int $perPage = 10): array
    {
        $offset = ($page - 1) * $perPage;

        $sql = "SELECT p.*, c.name as category_name, u.username as author_name 
                FROM posts p 
                LEFT JOIN categories c ON p.category_id = c.id 
                LEFT JOIN users u ON p.user_id = u.id 
                ORDER BY p.created_at DESC 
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
     * 获取最新文章
     */
    public function getLatest(int $limit = 5): array
    {
        $sql = "SELECT id, title, created_at FROM posts 
                WHERE status = 'published' 
                ORDER BY created_at DESC 
                LIMIT ?";

        return Database::query($sql, [$limit]);
    }
}
