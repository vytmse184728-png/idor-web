<?php
declare(strict_types=1);
require_once __DIR__ . '/../lib/idor_demo.php';

$pdo = db();
idor_demo_session_start();
ensure_idor_demo_ready($pdo);
$currentUser = idor_demo_current_user($pdo);
$accounts = idor_demo_all_accounts($pdo);
$next = (string)($_GET['next'] ?? $_POST['next'] ?? '/idor.php');
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $username = trim((string)($_POST['username'] ?? ''));
  $password = (string)($_POST['password'] ?? '');
  $user = idor_demo_login($pdo, $username, $password);
  if ($user) {
    idor_demo_write_log([
      'event_type' => 'login_success',
      'username' => $user['username'],
      'user_id' => (int)$user['id'],
      'role_name' => $user['role_name'],
      'source_ip' => (string)($_SERVER['REMOTE_ADDR'] ?? ''),
    ]);
    header('Location: ' . ($next !== '' ? $next : '/idor.php'));
    exit;
  }
  $error = 'Sign in failed.';
  idor_demo_write_log([
    'event_type' => 'login_failure',
    'username' => $username,
    'source_ip' => (string)($_SERVER['REMOTE_ADDR'] ?? ''),
  ]);
}
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Sign in</title>
  <link rel="stylesheet" href="/style.css">
</head>
<body>
<?php idor_demo_render_header($currentUser, 'Account sign in', 'login'); ?>
<main class="container">
  <section class="card narrow">
    <h2>Sign in</h2>
    <?php if ($currentUser): ?>
      <p>You are already signed in as <strong><?= e((string)$currentUser['full_name']) ?></strong>.</p>
      <div class="row">
        <a class="pill pill-primary" href="/idor_profile.php">My profile</a>
        <a class="pill" href="/idor_logout.php">Sign out</a>
      </div>
    <?php else: ?>
      <?php if ($error !== ''): ?><div class="error"><?= e($error) ?></div><?php endif; ?>
      <form method="post" class="form">
        <input type="hidden" name="next" value="<?= e($next) ?>">
        <label>
          Username
          <input name="username" required autocomplete="username">
        </label>
        <label>
          Password
          <input name="password" type="password" required autocomplete="current-password">
        </label>
        <div class="row">
          <button type="submit">Sign in</button>
          <a class="pill" href="/idor_register.php">Create account</a>
        </div>
      </form>
    <?php endif; ?>
  </section>

  <section class="card">
    <div class="row spaced">
      <h2 style="margin:0">Seed accounts</h2>
      <a class="pill" href="/idor_register.php">Create another account</a>
    </div>
    <table class="table" style="margin-top:10px">
      <thead>
        <tr>
          <th>ID</th>
          <th>Username</th>
          <th>Password</th>
          <th>Name</th>
          <th>Email</th>
          <th>Role</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($accounts as $account): ?>
          <tr>
            <td><?= (int)$account['id'] ?></td>
            <td><?= e((string)$account['username']) ?></td>
            <td><code><?= e((string)$account['password_plain']) ?></code></td>
            <td><?= e((string)$account['full_name']) ?></td>
            <td><?= e((string)$account['email']) ?></td>
            <td><span class="<?= e(idor_demo_badge_for_role((string)$account['role_name'])) ?>"><?= e((string)$account['role_name']) ?></span></td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </section>
</main>
</body>
</html>
