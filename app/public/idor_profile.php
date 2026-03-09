<?php
declare(strict_types=1);
require_once __DIR__ . '/../lib/idor_demo.php';

$pdo = db();
$currentUser = idor_demo_require_login($pdo);
$targetId = isset($_GET['id']) ? max(1, (int)$_GET['id']) : (int)$currentUser['id'];
$profile = idor_demo_find_user_any($pdo, $targetId);

if ($profile) {
  idor_demo_track_recent_profile($profile);
  idor_demo_write_log([
    'event_type' => 'profile_view',
    'viewer_user_id' => (int)$currentUser['id'],
    'viewer_username' => $currentUser['username'],
    'viewer_role' => $currentUser['role_name'],
    'target_user_id' => (int)$profile['id'],
    'target_username' => $profile['username'],
    'ownership_mismatch' => (int)$currentUser['id'] !== (int)$profile['id'],
    'source_ip' => (string)($_SERVER['REMOTE_ADDR'] ?? ''),
  ]);
}
$isOwnProfile = $profile && (int)$profile['id'] === (int)$currentUser['id'];
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Profile</title>
  <link rel="stylesheet" href="/style.css">
</head>
<body>
<?php idor_demo_render_header($currentUser, 'Profile view', 'profile'); ?>
<main class="container">
  <?php if (!$profile): ?>
    <section class="card narrow">
      <h2>Profile not found</h2>
      <p class="muted">No account exists for this profile.</p>
      <div class="row">
        <a class="pill pill-primary" href="/idor_profile.php">Back to my profile</a>
        <a class="pill" href="/idor.php">Overview</a>
      </div>
    </section>
  <?php else: ?>
    <section class="card profile-card">
      <div class="profile-top">
        <div class="avatar avatar-lg" style="background: <?= e((string)$profile['avatar_color']) ?>"><?= e(idor_demo_initials((string)$profile['full_name'])) ?></div>
        <div class="grow">
          <div class="row spaced">
            <div>
              <div class="eyebrow"><?= $isOwnProfile ? 'My profile' : 'Profile' ?></div>
              <h2 style="margin:0 0 6px 0"><?= e((string)$profile['full_name']) ?></h2>
              <div class="muted">@<?= e((string)$profile['username']) ?> · ID #<?= (int)$profile['id'] ?></div>
            </div>
            <span class="<?= e(idor_demo_badge_for_role((string)$profile['role_name'])) ?>"><?= e((string)$profile['role_name']) ?></span>
          </div>
          <div class="row" style="margin-top:14px">
            <a class="pill" href="/idor_profile.php">Back to my profile</a>
            <a class="pill" href="/idor_logs.php">Activity</a>
          </div>
        </div>
      </div>
    </section>

    <section class="grid grid-2">
      <article class="card">
        <h3 style="margin-top:0">Contact</h3>
        <div class="kv">
          <div>Email</div><div><?= e((string)$profile['email']) ?></div>
          <div>Phone</div><div><?= e((string)$profile['phone']) ?></div>
          <div>City</div><div><?= e((string)$profile['city']) ?></div>
          <div>Company</div><div><?= e((string)$profile['company']) ?></div>
        </div>
      </article>
      <article class="card">
        <h3 style="margin-top:0">Account</h3>
        <div class="kv">
          <div>Profile ID</div><div>#<?= (int)$profile['id'] ?></div>
          <div>Username</div><div>@<?= e((string)$profile['username']) ?></div>
          <div>Role</div><div><?= e((string)$profile['role_name']) ?></div>
          <div>Created</div><div><?= e((string)$profile['created_at']) ?></div>
        </div>
      </article>
    </section>

    <section class="card">
      <h3 style="margin-top:0">About</h3>
      <p class="bio-text"><?= nl2br(e((string)$profile['bio'])) ?></p>
    </section>
  <?php endif; ?>
</main>
</body>
</html>
