<?php
/**
 * 收藏操作处理
 */

require_once __DIR__ . '/functions.php';

header('Content-Type: application/json; charset=utf-8');

// 检查用户是否登录
if (!isUserLoggedIn()) {
    echo json_encode([
        'success' => false,
        'message' => '请先登录',
        'need_login' => true
    ]);
    exit;
}

$userId = getCurrentUserId();
$postId = (int) ($_POST['post_id'] ?? 0);
$action = $_POST['action'] ?? 'toggle';

if ($postId <= 0) {
    echo json_encode([
        'success' => false,
        'message' => '参数错误'
    ]);
    exit;
}

// 检查文章是否存在
$post = getPost($postId);
if (!$post) {
    echo json_encode([
        'success' => false,
        'message' => '文章不存在'
    ]);
    exit;
}

$result = toggleFavorite($userId, $postId);

echo json_encode([
    'success' => true,
    'favorited' => $result['favorited'],
    'message' => $result['message']
]);
