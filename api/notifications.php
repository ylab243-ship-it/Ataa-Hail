<?php
declare(strict_types=1);
require_once dirname(__DIR__) . '/includes/init.php';
header('Content-Type: application/json; charset=utf-8');

$user = current_user();
if (!$user) {
    http_response_code(401);
    echo json_encode(['ok' => false]);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $token = $_POST['csrf'] ?? '';
    if (!$token || !hash_equals($_SESSION['csrf'] ?? '', $token)) {
        http_response_code(400);
        echo json_encode(['ok' => false]);
        exit;
    }
    $action = $_POST['action'] ?? 'read_all';
    if ($action === 'read_one') {
        $id = (int) ($_POST['id'] ?? 0);
        db()->prepare('UPDATE notifications SET is_read = 1 WHERE id = ? AND user_id = ?')->execute([$id, $user['id']]);
    } else {
        db()->prepare('UPDATE notifications SET is_read = 1 WHERE user_id = ?')->execute([$user['id']]);
    }
}

$items = user_notifications((int) $user['id'], 15);
$out = [];
foreach ($items as $n) {
    $out[] = [
        'id' => (int) $n['id'],
        'title' => is_ar() ? $n['title_ar'] : $n['title_en'],
        'body' => is_ar() ? $n['body_ar'] : $n['body_en'],
        'link' => $n['link'] ? app_url($n['link']) : null,
        'type' => $n['type'],
        'is_read' => (int) $n['is_read'] === 1,
        'created_at' => $n['created_at'],
    ];
}

echo json_encode([
    'ok' => true,
    'unread' => unread_notifications_count((int) $user['id']),
    'items' => $out,
]);
