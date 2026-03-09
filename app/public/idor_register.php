<?php
declare(strict_types=1);
require_once __DIR__ . '/../lib/idor_demo.php';

$pdo = db();
idor_demo_session_start();
ensure_idor_demo_ready($pdo);
$currentUser = idor_demo_current_user($pdo);
$errors = [];
$values = [
  'username' => '',
  'full_name' => '',
  'email' => '',
  'company' => '',
  'phone' => '',
  'city' => '',
  'bio' => '',
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  foreach ($values as $key => $_) {
    $values[$key] = trim((string)($_POST[$key] ?? ''));
  }
  $user = idor_demo_create_account($pdo, $_POST, $errors);
  if ($user) {
    idor_demo_write_log([
      'event_type' => 'register_success',
      'user_id' => (int)$user['id'],
      'username' => $user['username'],
      'source_ip' => (string)($_SERVER['REMOTE_ADDR'] ?? ''),
    ]);
    header('Location: /idor_profile.php');
    exit;
  }
}
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Create account</title>
  <link rel="stylesheet" href="/style.css">
</head>
<body>
<?php idor_demo_render_header($currentUser, 'Create a new account', 'register'); ?>
<main class="container">
  <section class="card narrow">
    <h2>Create account</h2>
    <?php foreach ($errors as $error): ?>
      <div class="error" style="margin-bottom:10px"><?= e($error) ?></div>
    <?php endforeach; ?>
    <form method="post" class="form">
      <label>
        Username
        <input name="username" value="<?= e($values['username']) ?>" required>
      </label>
      <label>
        Password
        <input name="password" type="password" required>
      </label>
      <label>
        Full name
        <input name="full_name" value="<?= e($values['full_name']) ?>" required>
      </label>
      <label>
        Email
        <input name="email" type="email" value="<?= e($values['email']) ?>" required>
      </label>
      <div class="grid grid-2">
        <label>
          Company
          <input name="company" value="<?= e($values['company']) ?>" required>
        </label>
        <label>
          City
          <input name="city" value="<?= e($values['city']) ?>" required>
        </label>
      </div>
      <label>
        Phone
        <input name="phone" value="<?= e($values['phone']) ?>" placeholder="+84 900 000 000">
      </label>
      <label>
        Bio
        <textarea name="bio" rows="4" required><?= e($values['bio']) ?></textarea>
      </label>
      <div class="row">
        <button type="submit">Create account</button>
        <a class="pill" href="/idor_login.php">Sign in instead</a>
      </div>
    </form>
  </section>
</main>
</body>
</html>
