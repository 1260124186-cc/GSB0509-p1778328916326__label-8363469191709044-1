<?php
/**
 * 基础模型类
 * 
 * 提供通用的 CRUD 操作方法
 */

namespace App\Core;

abstract class Model
{
    protected string $table;
    protected string $primaryKey = 'id';

    /**
     * 获取所有记录
     */
    public function all(): array
    {
        $sql = "SELECT * FROM {$this->table} ORDER BY {$this->primaryKey} DESC";
        return Database::query($sql);
    }

    /**
     * 根据 ID 获取单条记录
     */
    public function find(int $id): ?array
    {
        $sql = "SELECT * FROM {$this->table} WHERE {$this->primaryKey} = ?";
        return Database::queryOne($sql, [$id]);
    }

    /**
     * 根据条件获取记录
     */
    public function where(array $conditions): array
    {
        $where = [];
        $params = [];

        foreach ($conditions as $key => $value) {
            $where[] = "$key = ?";
            $params[] = $value;
        }

        $whereClause = implode(' AND ', $where);
        $sql = "SELECT * FROM {$this->table} WHERE $whereClause ORDER BY {$this->primaryKey} DESC";

        return Database::query($sql, $params);
    }

    /**
     * 根据条件获取单条记录
     */
    public function whereOne(array $conditions): ?array
    {
        $where = [];
        $params = [];

        foreach ($conditions as $key => $value) {
            $where[] = "$key = ?";
            $params[] = $value;
        }

        $whereClause = implode(' AND ', $where);
        $sql = "SELECT * FROM {$this->table} WHERE $whereClause LIMIT 1";

        return Database::queryOne($sql, $params);
    }

    /**
     * 创建记录
     */
    public function create(array $data): int
    {
        $columns = implode(', ', array_keys($data));
        $placeholders = implode(', ', array_fill(0, count($data), '?'));

        $sql = "INSERT INTO {$this->table} ($columns) VALUES ($placeholders)";
        Database::execute($sql, array_values($data));

        return (int) Database::lastInsertId();
    }

    /**
     * 更新记录
     */
    public function update(int $id, array $data): bool
    {
        $set = [];
        $params = [];

        foreach ($data as $key => $value) {
            $set[] = "$key = ?";
            $params[] = $value;
        }

        $params[] = $id;
        $setClause = implode(', ', $set);
        $sql = "UPDATE {$this->table} SET $setClause WHERE {$this->primaryKey} = ?";

        return Database::execute($sql, $params) > 0;
    }

    /**
     * 删除记录
     */
    public function delete(int $id): bool
    {
        $sql = "DELETE FROM {$this->table} WHERE {$this->primaryKey} = ?";
        return Database::execute($sql, [$id]) > 0;
    }

    /**
     * 统计记录数
     */
    public function count(array $conditions = []): int
    {
        if (empty($conditions)) {
            $sql = "SELECT COUNT(*) as count FROM {$this->table}";
            $result = Database::queryOne($sql);
        } else {
            $where = [];
            $params = [];

            foreach ($conditions as $key => $value) {
                $where[] = "$key = ?";
                $params[] = $value;
            }

            $whereClause = implode(' AND ', $where);
            $sql = "SELECT COUNT(*) as count FROM {$this->table} WHERE $whereClause";
            $result = Database::queryOne($sql, $params);
        }

        return (int) ($result['count'] ?? 0);
    }

    /**
     * 分页查询
     */
    public function paginate(int $page = 1, int $perPage = 10, array $conditions = []): array
    {
        $offset = ($page - 1) * $perPage;

        if (empty($conditions)) {
            $sql = "SELECT * FROM {$this->table} ORDER BY {$this->primaryKey} DESC LIMIT ? OFFSET ?";
            $items = Database::query($sql, [$perPage, $offset]);
            $total = $this->count();
        } else {
            $where = [];
            $params = [];

            foreach ($conditions as $key => $value) {
                $where[] = "$key = ?";
                $params[] = $value;
            }

            $whereClause = implode(' AND ', $where);
            $sql = "SELECT * FROM {$this->table} WHERE $whereClause ORDER BY {$this->primaryKey} DESC LIMIT ? OFFSET ?";
            $params[] = $perPage;
            $params[] = $offset;
            $items = Database::query($sql, $params);
            $total = $this->count($conditions);
        }

        return [
            'items' => $items,
            'total' => $total,
            'page' => $page,
            'perPage' => $perPage,
            'totalPages' => ceil($total / $perPage)
        ];
    }
}
