<?php
declare(strict_types=1);
require_once __DIR__ . '/../lib/idor_demo.php';

$pdo = db();
idor_demo_session_start();
ensure_idor_demo_ready($pdo);
$currentUser = idor_demo_current_user($pdo);
if ($currentUser) {
  idor_demo_write_log([
    'event_type' => 'logout',
    'user_id' => (int)$currentUser['id'],
    'username' => $currentUser['username'],
    'source_ip' => (string)($_SERVER['REMOTE_ADDR'] ?? ''),
  ]);
}
idor_demo_logout();
header('Location: /idor.php');
exit;
