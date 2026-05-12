<?php
/**
 * 前台数据库连接和辅助函数
 */

// 启动 Session
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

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

// ==================
// 用户认证相关函数
// ==================

// 检查用户是否已登录
function isLoggedIn(): bool
{
    return isset($_SESSION['user_id']) && $_SESSION['user_id'] > 0;
}

// 获取当前登录用户
function getCurrentUser(): ?array
{
    if (!isLoggedIn()) {
        return null;
    }

    $userId = $_SESSION['user_id'];
    $sql = "SELECT id, username, email, role FROM users WHERE id = ?";
    $stmt = getDb()->prepare($sql);
    $stmt->execute([$userId]);
    $user = $stmt->fetch();
    return $user ?: null;
}

// 用户登录
function login(string $username, string $password): bool
{
    $sql = "SELECT * FROM users WHERE username = ?";
    $stmt = getDb()->prepare($sql);
    $stmt->execute([$username]);
    $user = $stmt->fetch();

    if ($user && password_verify($password, $user['password'])) {
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['username'] = $user['username'];
        $_SESSION['role'] = $user['role'];
        return true;
    }

    return false;
}

// 用户登出
function logout(): void
{
    session_destroy();
    session_start();
}

// 用户注册
function register(string $username, string $email, string $password): bool
{
    // 检查用户名是否已存在
    $checkSql = "SELECT COUNT(*) as count FROM users WHERE username = ? OR email = ?";
    $checkStmt = getDb()->prepare($checkSql);
    $checkStmt->execute([$username, $email]);
    $count = (int)$checkStmt->fetch()['count'];

    if ($count > 0) {
        return false;
    }

    // 创建用户
    $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
    $sql = "INSERT INTO users (username, email, password, role) VALUES (?, ?, ?, 'user')";
    $stmt = getDb()->prepare($sql);
    return $stmt->execute([$username, $email, $hashedPassword]);
}

// ==================
// 收藏相关函数
// ==================

// 检查是否已收藏
function isFavorited(int $postId): bool
{
    if (!isLoggedIn()) {
        return false;
    }

    $userId = $_SESSION['user_id'];
    $sql = "SELECT COUNT(*) as count FROM favorites WHERE user_id = ? AND post_id = ?";
    $stmt = getDb()->prepare($sql);
    $stmt->execute([$userId, $postId]);
    $result = $stmt->fetch();
    return ($result['count'] ?? 0) > 0;
}

// 添加收藏
function addFavorite(int $postId): bool
{
    if (!isLoggedIn()) {
        return false;
    }

    $userId = $_SESSION['user_id'];
    try {
        $sql = "INSERT IGNORE INTO favorites (user_id, post_id) VALUES (?, ?)";
        $stmt = getDb()->prepare($sql);
        return $stmt->execute([$userId, $postId]);
    } catch (\Exception $e) {
        return false;
    }
}

// 取消收藏
function removeFavorite(int $postId): bool
{
    if (!isLoggedIn()) {
        return false;
    }

    $userId = $_SESSION['user_id'];
    $sql = "DELETE FROM favorites WHERE user_id = ? AND post_id = ?";
    $stmt = getDb()->prepare($sql);
    return $stmt->execute([$userId, $postId]);
}

// 切换收藏状态
function toggleFavorite(int $postId): array
{
    if (!isLoggedIn()) {
        return ['success' => false, 'message' => '请先登录', 'favorited' => false, 'count' => 0];
    }

    $favorited = isFavorited($postId);

    if ($favorited) {
        removeFavorite($postId);
        $newFavorited = false;
        $message = '已取消收藏';
    } else {
        addFavorite($postId);
        $newFavorited = true;
        $message = '收藏成功';
    }

    $count = getFavoriteCount($postId);

    return [
        'success' => true,
        'message' => $message,
        'favorited' => $newFavorited,
        'count' => $count
    ];
}

// 获取用户收藏列表
function getUserFavorites(int $page = 1, int $perPage = 10): array
{
    if (!isLoggedIn()) {
        return ['items' => [], 'total' => 0, 'page' => 1, 'perPage' => $perPage, 'totalPages' => 0];
    }

    $userId = $_SESSION['user_id'];
    $page = max(1, (int)$page);
    $perPage = max(1, (int)$perPage);
    $offset = ($page - 1) * $perPage;

    $sql = "SELECT f.*, p.title, p.excerpt, p.created_at as post_created_at, p.category_id,
                   c.name as category_name, u.username as author_name
            FROM favorites f
            LEFT JOIN posts p ON f.post_id = p.id
            LEFT JOIN categories c ON p.category_id = c.id
            LEFT JOIN users u ON p.user_id = u.id
            WHERE f.user_id = ? AND p.status = 'published'
            ORDER BY f.created_at DESC
            LIMIT {$perPage} OFFSET {$offset}";

    $stmt = getDb()->prepare($sql);
    $stmt->execute([$userId]);
    $items = $stmt->fetchAll();

    $countSql = "SELECT COUNT(*) as count FROM favorites f
                 LEFT JOIN posts p ON f.post_id = p.id
                 WHERE f.user_id = ? AND p.status = 'published'";
    $countStmt = getDb()->prepare($countSql);
    $countStmt->execute([$userId]);
    $total = (int)$countStmt->fetch()['count'];

    return [
        'items' => $items,
        'total' => $total,
        'page' => $page,
        'perPage' => $perPage,
        'totalPages' => ceil($total / $perPage)
    ];
}

// 获取文章收藏数
function getFavoriteCount(int $postId): int
{
    $sql = "SELECT COUNT(*) as count FROM favorites WHERE post_id = ?";
    $stmt = getDb()->prepare($sql);
    $stmt->execute([$postId]);
    $result = $stmt->fetch();
    return (int)($result['count'] ?? 0);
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
