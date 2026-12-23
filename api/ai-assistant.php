<?php
declare(strict_types=1);
require_once dirname(__DIR__) . '/includes/init.php';
header('Content-Type: application/json; charset=utf-8');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['ok' => false]);
    exit;
}

$payload = json_decode(file_get_contents('php://input') ?: '{}', true);
if (!is_array($payload)) {
    $payload = $_POST;
}
$message = trim((string) ($payload['message'] ?? ''));
$reply = ai_assistant_reply($message);
echo json_encode([
    'ok' => true,
    'reply' => is_ar() ? $reply['ar'] : $reply['en'],
    'links' => array_map(static function ($l) {
        return [
            'label' => is_ar() ? $l['label_ar'] : $l['label_en'],
            'url' => $l['url'],
        ];
    }, $reply['links']),
]);
