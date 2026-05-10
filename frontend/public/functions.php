<?php
/**
 * 前台数据库连接和辅助函数
 */

// 数据库连接
function getDb(): PDO
{
    static $pdo = null;

    if ($pdo === null) {
        $config = require __DIR__ . '/config.php';

        $dsn = sprintf(
            "mysql:host=%s;port=%s;dbname=%s;charset=%s",
            $config['host'],
            $config['port'],
            $config['database'],
            $config['charset']
        );

        $pdo = new PDO($dsn, $config['username'], $config['password'], [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false,
        ]);
    }

    return $pdo;
}

// 获取所有分类（带文章数量）
function getCategories(): array
{
    $sql = "SELECT c.*, COUNT(p.id) as post_count 
            FROM categories c 
            LEFT JOIN posts p ON c.id = p.category_id AND p.status = 'published' 
            GROUP BY c.id 
            ORDER BY c.name ASC";
    return getDb()->query($sql)->fetchAll();
}

function getFavoriteCategories(int $userId): array
{
    $sql = "SELECT c.*, COUNT(f.id) as post_count
            FROM categories c
            INNER JOIN posts p ON c.id = p.category_id AND p.status = 'published'
            INNER JOIN favorites f ON f.post_id = p.id AND f.user_id = ?
            GROUP BY c.id
            HAVING post_count > 0
            ORDER BY c.name ASC";
    $stmt = getDb()->prepare($sql);
    $stmt->execute([$userId]);
    return $stmt->fetchAll();
}

// 获取最新文章
function getLatestPosts(int $limit = 5): array
{
    $limit = max(1, (int) $limit);
    $sql = "SELECT id, title, created_at FROM posts WHERE status = 'published' ORDER BY created_at DESC LIMIT {$limit}";
    $stmt = getDb()->prepare($sql);
    $stmt->execute();
    return $stmt->fetchAll();
}

// 获取已发布文章（分页）
function getPosts(int $page = 1, int $perPage = 5): array
{
    $page = max(1, (int) $page);
    $perPage = max(1, (int) $perPage);

    $countSql = "SELECT COUNT(*) as count FROM posts WHERE status = 'published'";
    $total = (int) getDb()->query($countSql)->fetch()['count'];
    $totalPages = max(1, (int) ceil($total / $perPage));
    $page = min($page, $totalPages);
    $offset = ($page - 1) * $perPage;

    $sql = "SELECT p.*, c.name as category_name, u.username as author_name 
            FROM posts p 
            LEFT JOIN categories c ON p.category_id = c.id 
            LEFT JOIN users u ON p.user_id = u.id 
            WHERE p.status = 'published' 
            ORDER BY p.created_at DESC 
            LIMIT {$perPage} OFFSET {$offset}";

    $stmt = getDb()->prepare($sql);
    $stmt->execute();
    $items = $stmt->fetchAll();

    return [
        'items' => $items,
        'total' => $total,
        'page' => $page,
        'perPage' => $perPage,
        'totalPages' => $totalPages
    ];
}

// 获取单篇文章详情
function getPost(int $id): ?array
{
    $sql = "SELECT p.*, c.name as category_name, u.username as author_name 
            FROM posts p 
            LEFT JOIN categories c ON p.category_id = c.id 
            LEFT JOIN users u ON p.user_id = u.id 
            WHERE p.id = ? AND p.status = 'published'";

    $stmt = getDb()->prepare($sql);
    $stmt->execute([$id]);
    $result = $stmt->fetch();
    return $result ?: null;
}

// 获取文章评论
function getComments(int $postId): array
{
    $sql = "SELECT * FROM comments WHERE post_id = ? AND status = 'approved' ORDER BY created_at DESC";
    $stmt = getDb()->prepare($sql);
    $stmt->execute([$postId]);
    return $stmt->fetchAll();
}

// 添加评论
function addComment(int $postId, string $name, string $email, string $content): bool
{
    $sql = "INSERT INTO comments (post_id, author_name, author_email, content, status) VALUES (?, ?, ?, ?, 'pending')";
    $stmt = getDb()->prepare($sql);
    return $stmt->execute([$postId, $name, $email, $content]);
}

// 获取分类下的文章
function getPostsByCategory(int $categoryId, int $page = 1, int $perPage = 5): array
{
    $page = max(1, (int) $page);
    $perPage = max(1, (int) $perPage);

    $countSql = "SELECT COUNT(*) as count FROM posts WHERE category_id = ? AND status = 'published'";
    $countStmt = getDb()->prepare($countSql);
    $countStmt->execute([$categoryId]);
    $total = (int) $countStmt->fetch()['count'];
    $totalPages = max(1, (int) ceil($total / $perPage));
    $page = min($page, $totalPages);
    $offset = ($page - 1) * $perPage;

    $sql = "SELECT p.*, c.name as category_name, u.username as author_name 
            FROM posts p 
            LEFT JOIN categories c ON p.category_id = c.id 
            LEFT JOIN users u ON p.user_id = u.id 
            WHERE p.category_id = ? AND p.status = 'published' 
            ORDER BY p.created_at DESC 
            LIMIT {$perPage} OFFSET {$offset}";

    $stmt = getDb()->prepare($sql);
    $stmt->execute([$categoryId]);
    $items = $stmt->fetchAll();

    return [
        'items' => $items,
        'total' => $total,
        'page' => $page,
        'perPage' => $perPage,
        'totalPages' => $totalPages
    ];
}

// 获取分类信息
function getCategory(int $id): ?array
{
    $sql = "SELECT * FROM categories WHERE id = ?";
    $stmt = getDb()->prepare($sql);
    $stmt->execute([$id]);
    $result = $stmt->fetch();
    return $result ?: null;
}

// 搜索文章
function searchPosts(string $keyword, int $page = 1, int $perPage = 5, ?int $categoryId = null): array
{
    $page = max(1, (int) $page);
    $perPage = max(1, (int) $perPage);
    $like = "%$keyword%";

    $whereSql = "p.status = 'published' AND (p.title LIKE ? OR p.content LIKE ?)";
    $params = [$like, $like];

    if ($categoryId) {
        $whereSql .= " AND p.category_id = ?";
        $params[] = $categoryId;
    }

    $countSql = "SELECT COUNT(*) as count FROM posts p WHERE {$whereSql}";
    $countStmt = getDb()->prepare($countSql);
    $countStmt->execute($params);
    $total = (int) $countStmt->fetch()['count'];
    $totalPages = $total > 0 ? (int) ceil($total / $perPage) : 0;
    if ($totalPages > 0) {
        $page = min($page, $totalPages);
    } else {
        $page = 1;
    }
    $offset = ($page - 1) * $perPage;

    $sql = "SELECT p.*, c.name as category_name, u.username as author_name 
            FROM posts p 
            LEFT JOIN categories c ON p.category_id = c.id 
            LEFT JOIN users u ON p.user_id = u.id 
            WHERE {$whereSql}
            ORDER BY p.created_at DESC 
            LIMIT {$perPage} OFFSET {$offset}";

    $stmt = getDb()->prepare($sql);
    $stmt->execute($params);
    $items = $stmt->fetchAll();

    return [
        'items' => $items,
        'total' => $total,
        'page' => $page,
        'perPage' => $perPage,
        'totalPages' => $totalPages
    ];
}

// 格式化日期
function formatDate(string $date): string
{
    return date('Y年m月d日', strtotime($date));
}

// 安全输出
function e(string $str): string
{
    return htmlspecialchars($str, ENT_QUOTES, 'UTF-8');
}

function ensureSession(): void
{
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }
}

function getLoggedInUserId(): int
{
    ensureSession();
    return (int) ($_SESSION['user_id'] ?? 0);
}

function getLoggedInUsername(): string
{
    ensureSession();
    return $_SESSION['username'] ?? '';
}

function frontendLogin(string $username, string $password): bool
{
    ensureSession();

    $sql = "SELECT id, username, password, role FROM users WHERE username = ?";
    $stmt = getDb()->prepare($sql);
    $stmt->execute([$username]);
    $user = $stmt->fetch();

    if (!$user || !password_verify($password, $user['password'])) {
        return false;
    }

    $_SESSION['user_id'] = $user['id'];
    $_SESSION['username'] = $user['username'];
    $_SESSION['role'] = $user['role'];
    return true;
}

function frontendLogout(): void
{
    ensureSession();
    $_SESSION = [];
    session_destroy();
}

function isFavorited(int $postId): bool
{
    $userId = getLoggedInUserId();
    if ($userId === 0) {
        return false;
    }

    $sql = "SELECT id FROM favorites WHERE user_id = ? AND post_id = ?";
    $stmt = getDb()->prepare($sql);
    $stmt->execute([$userId, $postId]);
    return $stmt->fetch() !== false;
}

function toggleFavorite(int $postId): bool
{
    $userId = getLoggedInUserId();
    if ($userId === 0 || $postId <= 0) {
        return false;
    }

    $sql = "SELECT id FROM favorites WHERE user_id = ? AND post_id = ?";
    $stmt = getDb()->prepare($sql);
    $stmt->execute([$userId, $postId]);
    $existing = $stmt->fetch();

    if ($existing) {
        $delSql = "DELETE FROM favorites WHERE id = ?";
        $delStmt = getDb()->prepare($delSql);
        $delStmt->execute([$existing['id']]);
        return false;
    }

    $insSql = "INSERT INTO favorites (user_id, post_id) VALUES (?, ?)";
    $insStmt = getDb()->prepare($insSql);
    $insStmt->execute([$userId, $postId]);
    return true;
}

function removeFavorite(int $postId): bool
{
    $userId = getLoggedInUserId();
    if ($userId === 0 || $postId <= 0) {
        return false;
    }

    $sql = "DELETE FROM favorites WHERE user_id = ? AND post_id = ?";
    $stmt = getDb()->prepare($sql);
    $stmt->execute([$userId, $postId]);
    return $stmt->rowCount() > 0;
}

function getFavoritePosts(int $page = 1, int $perPage = 5): array
{
    $userId = getLoggedInUserId();

    if ($userId === 0) {
        return ['items' => [], 'total' => 0, 'page' => 1, 'perPage' => $perPage, 'totalPages' => 0];
    }

    $page = max(1, (int) $page);
    $perPage = max(1, (int) $perPage);

    $countSql = "SELECT COUNT(*) as count FROM favorites WHERE user_id = ?";
    $countStmt = getDb()->prepare($countSql);
    $countStmt->execute([$userId]);
    $total = (int) $countStmt->fetch()['count'];
    $totalPages = max(1, (int) ceil($total / $perPage));
    $page = min($page, $totalPages);
    $offset = ($page - 1) * $perPage;

    $sql = "SELECT f.created_at as favorited_at, p.*, c.name as category_name, u.username as author_name
            FROM favorites f
            INNER JOIN posts p ON f.post_id = p.id
            LEFT JOIN categories c ON p.category_id = c.id
            LEFT JOIN users u ON p.user_id = u.id
            WHERE f.user_id = ? AND p.status = 'published'
            ORDER BY f.created_at DESC
            LIMIT {$perPage} OFFSET {$offset}";

    $stmt = getDb()->prepare($sql);
    $stmt->execute([$userId]);
    $items = $stmt->fetchAll();

    return [
        'items' => $items,
        'total' => $total,
        'page' => $page,
        'perPage' => $perPage,
        'totalPages' => $totalPages
    ];
}
