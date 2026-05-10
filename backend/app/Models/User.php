<?php
/**
 * 用户模型
 */

namespace App\Models;

use App\Core\Model;
use App\Core\Database;

class User extends Model
{
    protected string $table = 'users';

    /**
     * 分页获取用户
     */
    public function getPaged(int $page = 1, int $perPage = 10): array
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

        $sql = "SELECT * FROM {$this->table} ORDER BY {$this->primaryKey} DESC LIMIT {$perPage} OFFSET {$offset}";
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
     * 根据用户名查找用户
     */
    public function findByUsername(string $username): ?array
    {
        return $this->whereOne(['username' => $username]);
    }

    /**
     * 验证密码
     */
    public function verifyPassword(string $password, string $hash): bool
    {
        return password_verify($password, $hash);
    }

    /**
     * 创建用户（密码自动加密）
     */
    public function createUser(array $data): int
    {
        $data['password'] = password_hash($data['password'], PASSWORD_DEFAULT);
        return $this->create($data);
    }

    /**
     * 更新密码
     */
    public function updatePassword(int $id, string $newPassword): bool
    {
        return $this->update($id, [
            'password' => password_hash($newPassword, PASSWORD_DEFAULT)
        ]);
    }
}
