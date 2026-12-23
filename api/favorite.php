<?php
declare(strict_types=1);

require_once dirname(__DIR__) . '/includes/init.php';

header('Content-Type: application/json; charset=utf-8');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['ok' => false, 'message' => 'Method not allowed']);
    exit;
}

$token = $_POST['csrf'] ?? '';
if (!$token || !hash_equals($_SESSION['csrf'] ?? '', $token)) {
    http_response_code(400);
    echo json_encode(['ok' => false, 'message' => is_ar() ? 'طلب غير صالح' : 'Invalid request']);
    exit;
}

$user = current_user();
if (!$user) {
    http_response_code(401);
    echo json_encode(['ok' => false, 'message' => t('login_required')]);
    exit;
}

if ($user['role'] !== 'volunteer') {
    http_response_code(403);
    echo json_encode(['ok' => false, 'message' => t('no_permission')]);
    exit;
}

$opportunityId = (int) ($_POST['opportunity_id'] ?? 0);
if ($opportunityId <= 0) {
    http_response_code(422);
    echo json_encode(['ok' => false, 'message' => t('fill_required')]);
    exit;
}

$opp = db()->prepare('SELECT id FROM opportunities WHERE id = ? LIMIT 1');
$opp->execute([$opportunityId]);
if (!$opp->fetch()) {
    http_response_code(404);
    echo json_encode(['ok' => false, 'message' => t('no_opps')]);
    exit;
}

$userId = (int) $user['id'];
$exists = db()->prepare('SELECT id FROM favorites WHERE user_id = ? AND opportunity_id = ? LIMIT 1');
$exists->execute([$userId, $opportunityId]);
$row = $exists->fetch();

if ($row) {
    db()->prepare('DELETE FROM favorites WHERE id = ?')->execute([(int) $row['id']]);
    echo json_encode(['ok' => true, 'favorited' => false, 'message' => t('fav_removed')]);
    exit;
}

db()->prepare('INSERT INTO favorites (user_id, opportunity_id) VALUES (?, ?)')->execute([$userId, $opportunityId]);
echo json_encode(['ok' => true, 'favorited' => true, 'message' => t('fav_added')]);
