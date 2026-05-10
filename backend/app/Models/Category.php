<?php
/**
 * 分类模型
 */

namespace App\Models;

use App\Core\Model;
use App\Core\Database;

class Category extends Model
{
    protected string $table = 'categories';

    /**
     * 获取所有分类及其文章数量
     */
    public function getAllWithCount(): array
    {
        $sql = "SELECT c.*, COUNT(p.id) as post_count 
                FROM categories c 
                LEFT JOIN posts p ON c.id = p.category_id AND p.status = 'published' 
                GROUP BY c.id 
                ORDER BY c.name ASC";

        return Database::query($sql);
    }

    /**
     * 分页获取分类及文章数量
     */
    public function getPagedWithCount(int $page = 1, int $perPage = 10): array
    {
        $page = max(1, (int) $page);
        $perPage = max(1, (int) $perPage);
        $total = $this->count();
        $totalPages = $total > 0 ? (int) ceil($total / $perPage) : 0;
        if ($totalPages > 0) {
            $page = min($page, $totalPages);
        } else {
            $page = 1;
        }
        $offset = ($page - 1) * $perPage;

        $sql = "SELECT c.*, COUNT(p.id) as post_count 
                FROM categories c 
                LEFT JOIN posts p ON c.id = p.category_id AND p.status = 'published' 
                GROUP BY c.id 
                ORDER BY c.name ASC 
                LIMIT {$perPage} OFFSET {$offset}";

        $items = Database::query($sql);

        return [
            'items' => $items,
            'total' => $total,
            'page' => $page,
            'perPage' => $perPage,
            'totalPages' => $totalPages
        ];
    }

    /**
     * 根据名称查找分类
     */
    public function findByName(string $name): ?array
    {
        return $this->whereOne(['name' => $name]);
    }

    /**
     * 清空分类下文章归属
     */
    public function clearPostsCategory(int $categoryId): void
    {
        $sql = "UPDATE posts SET category_id = NULL WHERE category_id = ?";
        Database::execute($sql, [$categoryId]);
    }
}
