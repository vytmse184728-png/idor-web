<?php
declare(strict_types=1);
require_once __DIR__ . '/../lib/idor_demo.php';

$pdo = db();
idor_demo_session_start();
ensure_idor_demo_ready($pdo);
if ($_SERVER['REQUEST_METHOD'] === 'POST' && (string)($_POST['action'] ?? '') === 'clear') {
  idor_demo_clear_logs();
  header('Location: /idor_logs.php');
  exit;
}
$logs = idor_demo_read_logs(200);
$currentUser = idor_demo_current_user($pdo);
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Activity</title>
  <link rel="stylesheet" href="/style.css">
</head>
<body>
<?php idor_demo_render_header($currentUser, 'Activity history', 'logs'); ?>
<main class="container">
  <section class="card">
    <div class="row spaced">
      <div>
        <h2 style="margin:0 0 6px 0">Recent activity</h2>
        <div class="muted">Login, registration, and profile view events.</div>
      </div>
      <div class="row">
        <?php if ($currentUser): ?>
          <a class="pill" href="/idor_profile.php?id=<?= (int)$currentUser['id'] ?>">My profile</a>
          <a class="pill" href="/idor_directory.php">Directory</a>
        <?php else: ?>
          <a class="pill" href="/idor_login.php">Sign in</a>
        <?php endif; ?>
        <form method="post">
          <input type="hidden" name="action" value="clear">
          <button type="submit">Clear history</button>
        </form>
      </div>
    </div>
  </section>

  <section class="card">
    <?php if (!$logs): ?>
      <div class="muted">No activity recorded yet.</div>
    <?php else: ?>
      <div class="log-list">
        <?php foreach ($logs as $event): ?>
          <article class="log-item">
            <div class="row spaced">
              <strong><?= e((string)($event['event_type'] ?? 'event')) ?></strong>
              <span class="muted"><?= e((string)($event['logged_at'] ?? '')) ?></span>
            </div>
            <pre><?= e((string)json_encode($event, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES)) ?></pre>
          </article>
        <?php endforeach; ?>
      </div>
    <?php endif; ?>
  </section>
</main>
</body>
</html>
