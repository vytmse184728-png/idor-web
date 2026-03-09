<?php
declare(strict_types=1);
require_once __DIR__ . '/../lib/idor_demo.php';

$pdo = db();
idor_demo_session_start();
ensure_idor_demo_ready($pdo);
$currentUser = idor_demo_current_user($pdo);
$stats = idor_demo_stats($pdo);
$seedAccounts = idor_demo_all_accounts($pdo);
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>IDOR Web</title>
  <link rel="stylesheet" href="/style.css">
</head>
<body>
<?php idor_demo_render_header($currentUser, 'Profile portal', 'home'); ?>

<main class="container">
  <?php if (!$currentUser): ?>
    <section class="card hero-card">
      <div class="hero-grid">
        <div>
          <div class="eyebrow">Welcome</div>
          <h2 style="margin:6px 0">Create an account or sign in</h2>
          <p class="muted">After authentication, the app opens only your own profile by default.</p>
          <div class="row" style="margin-top:14px">
            <a class="pill pill-primary" href="/idor_register.php">Create account</a>
            <a class="pill" href="/idor_login.php">Sign in</a>
            <a class="pill" href="/idor_logs.php">Activity</a>
          </div>
        </div>
        <div class="quick-stack">
          <div class="mini-card">
            <div class="stat-label">Accounts in system</div>
            <div class="stat-value"><?= (int)$stats['total_accounts'] ?></div>
          </div>
          <div class="mini-card">
            <div class="stat-label">Seed accounts</div>
            <div class="row" style="margin-top:8px">
              <?php foreach (array_slice($seedAccounts, 0, 6) as $account): ?>
                <span class="<?= e(idor_demo_badge_for_role((string)$account['role_name'])) ?>"><?= e((string)$account['username']) ?></span>
              <?php endforeach; ?>
              <?php if (count($seedAccounts) > 6): ?>
                <span class="badge">+<?= count($seedAccounts) - 6 ?></span>
              <?php endif; ?>
            </div>
          </div>
        </div>
      </div>
    </section>
  <?php else: ?>
    <section class="card hero-card">
      <div class="hero-grid">
        <div>
          <div class="eyebrow">Signed in account</div>
          <h2 style="margin:6px 0"><?= e((string)$currentUser['full_name']) ?></h2>
          <div class="muted">@<?= e((string)$currentUser['username']) ?> · <?= e((string)$currentUser['email']) ?></div>
          <div class="row" style="margin-top:14px">
            <a class="pill pill-primary" href="/idor_profile.php">My profile</a>
            <a class="pill" href="/idor_logs.php">Activity</a>
            <a class="pill" href="/idor_logout.php">Sign out</a>
          </div>
        </div>
        <div class="quick-stack">
          <div class="mini-card">
            <div class="stat-label">Profile ID</div>
            <div class="stat-value">#<?= (int)$currentUser['id'] ?></div>
          </div>
          <div class="mini-card">
            <div class="stat-label">Account scope</div>
            <strong><?= e((string)$currentUser['role_name']) ?></strong>
            <div class="muted" style="margin-top:6px"><?= e((string)$currentUser['company']) ?></div>
          </div>
        </div>
      </div>
    </section>
  <?php endif; ?>

  <section class="grid grid-3">
    <article class="stat-card">
      <div class="stat-label">Total accounts</div>
      <div class="stat-value"><?= (int)$stats['total_accounts'] ?></div>
    </article>
    <article class="stat-card">
      <div class="stat-label">Customers</div>
      <div class="stat-value"><?= (int)$stats['customers'] ?></div>
    </article>
    <article class="stat-card">
      <div class="stat-label">Admins</div>
      <div class="stat-value"><?= (int)$stats['admins'] ?></div>
    </article>
  </section>

  <?php if ($currentUser): ?>
    <section class="card">
      <div class="row spaced">
        <div>
          <h2 style="margin:0">Your account</h2>
          <div class="muted">This page links only to your own profile.</div>
        </div>
        <a class="pill" href="/idor_profile.php">Open my profile</a>
      </div>
      <div class="grid grid-2" style="margin-top:14px">
        <article class="mini-card">
          <div class="stat-label">Company</div>
          <strong><?= e((string)$currentUser['company']) ?></strong>
          <div class="muted" style="margin-top:6px"><?= e((string)$currentUser['city']) ?></div>
        </article>
        <article class="mini-card">
          <div class="stat-label">Role</div>
          <strong><?= e((string)$currentUser['role_name']) ?></strong>
          <div class="muted" style="margin-top:6px">Profile opens in owner view by default.</div>
        </article>
      </div>
    </section>
  <?php endif; ?>
</main>
</body>
</html>
