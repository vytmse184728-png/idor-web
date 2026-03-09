<?php
declare(strict_types=1);

require_once __DIR__ . '/db.php';

function idor_demo_session_start(): void {
  if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
  }
}

function idor_demo_log_path(): string {
  return rtrim(sys_get_temp_dir(), DIRECTORY_SEPARATOR) . DIRECTORY_SEPARATOR . 'sqlweb_idor_demo.jsonl';
}

function idor_demo_seed_users(): array {
  return [
    [
      'id' => 1,
      'username' => 'alice',
      'password_plain' => 'demo123',
      'full_name' => 'Alice Nguyen',
      'email' => 'alice@idorweb.demo',
      'role_name' => 'customer',
      'bio' => 'Product designer who loves clean dashboards and late-night coffee runs.',
      'company' => 'Horizon Studio',
      'phone' => '+84 901 555 101',
      'city' => 'Ho Chi Minh City',
      'avatar_color' => '#38bdf8',
      'created_at' => '2026-03-01 08:00:00',
    ],
    [
      'id' => 2,
      'username' => 'bob',
      'password_plain' => 'demo123',
      'full_name' => 'Bob Tran',
      'email' => 'bob@idorweb.demo',
      'role_name' => 'customer',
      'bio' => 'Operations lead coordinating vendor rollouts and regional delivery teams.',
      'company' => 'Northwind Supply',
      'phone' => '+84 903 222 102',
      'city' => 'Da Nang',
      'avatar_color' => '#f97316',
      'created_at' => '2026-03-02 09:10:00',
    ],
    [
      'id' => 3,
      'username' => 'admin',
      'password_plain' => 'demo123',
      'full_name' => 'Admin Demo',
      'email' => 'admin@idorweb.demo',
      'role_name' => 'admin',
      'bio' => 'Internal support account used for validating access control scenarios.',
      'company' => 'IDOR Web',
      'phone' => '+84 908 000 103',
      'city' => 'Thu Duc City',
      'avatar_color' => '#a78bfa',
      'created_at' => '2026-03-03 10:15:00',
    ],
    [
      'id' => 4,
      'username' => 'carol',
      'password_plain' => 'demo123',
      'full_name' => 'Carol Pham',
      'email' => 'carol@idorweb.demo',
      'role_name' => 'customer',
      'bio' => 'Finance analyst keeping an eye on renewal pipelines and regional budgets.',
      'company' => 'Blue Harbor Finance',
      'phone' => '+84 905 444 104',
      'city' => 'Hai Phong',
      'avatar_color' => '#10b981',
      'created_at' => '2026-03-04 11:20:00',
    ],
    [
      'id' => 5,
      'username' => 'david',
      'password_plain' => 'demo123',
      'full_name' => 'David Le',
      'email' => 'david@idorweb.demo',
      'role_name' => 'customer',
      'bio' => 'Sales manager handling partner accounts and quarterly pipeline reviews.',
      'company' => 'Summit Commerce',
      'phone' => '+84 907 777 105',
      'city' => 'Can Tho',
      'avatar_color' => '#f43f5e',
      'created_at' => '2026-03-05 13:40:00',
    ],
    [
      'id' => 6,
      'username' => 'emma',
      'password_plain' => 'demo123',
      'full_name' => 'Emma Vo',
      'email' => 'emma@idorweb.demo',
      'role_name' => 'customer',
      'bio' => 'Customer success specialist tracking onboarding milestones for enterprise users.',
      'company' => 'Lumen Cloud',
      'phone' => '+84 909 123 106',
      'city' => 'Nha Trang',
      'avatar_color' => '#eab308',
      'created_at' => '2026-03-06 15:05:00',
    ],
    [
      'id' => 7,
      'username' => 'frank',
      'password_plain' => 'demo123',
      'full_name' => 'Frank Hoang',
      'email' => 'frank@idorweb.demo',
      'role_name' => 'customer',
      'bio' => 'Field engineer coordinating site visits, hardware swaps, and deployment notes.',
      'company' => 'Vertex Systems',
      'phone' => '+84 912 888 107',
      'city' => 'Hue',
      'avatar_color' => '#22c55e',
      'created_at' => '2026-03-07 08:25:00',
    ],
    [
      'id' => 8,
      'username' => 'grace',
      'password_plain' => 'demo123',
      'full_name' => 'Grace Bui',
      'email' => 'grace@idorweb.demo',
      'role_name' => 'customer',
      'bio' => 'Marketing lead planning campaign launches and content review calendars.',
      'company' => 'Aurora Media',
      'phone' => '+84 914 666 108',
      'city' => 'Vung Tau',
      'avatar_color' => '#14b8a6',
      'created_at' => '2026-03-08 09:55:00',
    ],
  ];
}

function idor_demo_avatar_palette(): array {
  return ['#38bdf8', '#f97316', '#10b981', '#a78bfa', '#f43f5e', '#eab308', '#22c55e', '#14b8a6'];
}

function idor_demo_column_exists(PDO $pdo, string $table, string $column): bool {
  $stmt = $pdo->prepare('SELECT COUNT(*) FROM INFORMATION_SCHEMA.COLUMNS WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = :table_name AND COLUMN_NAME = :column_name');
  $stmt->execute([':table_name' => $table, ':column_name' => $column]);
  return (int)$stmt->fetchColumn() > 0;
}

function ensure_idor_demo_ready(PDO $pdo): void {
  static $ready = false;
  if ($ready) {
    return;
  }

  $pdo->exec('CREATE TABLE IF NOT EXISTS idor_users (
      id INT AUTO_INCREMENT PRIMARY KEY,
      username VARCHAR(64) NOT NULL UNIQUE,
      password_plain VARCHAR(255) NOT NULL,
      full_name VARCHAR(255) NOT NULL,
      email VARCHAR(255) NOT NULL,
      role_name VARCHAR(32) NOT NULL DEFAULT "customer",
      bio TEXT NOT NULL,
      company VARCHAR(255) NOT NULL,
      phone VARCHAR(64) NOT NULL,
      city VARCHAR(128) NOT NULL,
      avatar_color VARCHAR(16) NOT NULL DEFAULT "#38bdf8",
      created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
      INDEX idx_role_name (role_name)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci');

  $missingColumns = [
    'bio' => 'ALTER TABLE idor_users ADD COLUMN bio TEXT NOT NULL AFTER role_name',
    'company' => 'ALTER TABLE idor_users ADD COLUMN company VARCHAR(255) NOT NULL DEFAULT "" AFTER bio',
    'phone' => 'ALTER TABLE idor_users ADD COLUMN phone VARCHAR(64) NOT NULL DEFAULT "" AFTER company',
    'city' => 'ALTER TABLE idor_users ADD COLUMN city VARCHAR(128) NOT NULL DEFAULT "" AFTER phone',
    'avatar_color' => 'ALTER TABLE idor_users ADD COLUMN avatar_color VARCHAR(16) NOT NULL DEFAULT "#38bdf8" AFTER city',
    'created_at' => 'ALTER TABLE idor_users ADD COLUMN created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP AFTER avatar_color',
  ];
  foreach ($missingColumns as $column => $sql) {
    if (!idor_demo_column_exists($pdo, 'idor_users', $column)) {
      $pdo->exec($sql);
    }
  }

  $seedStmt = $pdo->prepare('INSERT INTO idor_users (id, username, password_plain, full_name, email, role_name, bio, company, phone, city, avatar_color, created_at)
    VALUES (:id, :username, :password_plain, :full_name, :email, :role_name, :bio, :company, :phone, :city, :avatar_color, :created_at)
    ON DUPLICATE KEY UPDATE
      username = VALUES(username),
      password_plain = VALUES(password_plain),
      full_name = VALUES(full_name),
      email = VALUES(email),
      role_name = VALUES(role_name),
      bio = VALUES(bio),
      company = VALUES(company),
      phone = VALUES(phone),
      city = VALUES(city),
      avatar_color = VALUES(avatar_color),
      created_at = VALUES(created_at)');

  foreach (idor_demo_seed_users() as $user) {
    $seedStmt->execute([
      ':id' => $user['id'],
      ':username' => $user['username'],
      ':password_plain' => $user['password_plain'],
      ':full_name' => $user['full_name'],
      ':email' => $user['email'],
      ':role_name' => $user['role_name'],
      ':bio' => $user['bio'],
      ':company' => $user['company'],
      ':phone' => $user['phone'],
      ':city' => $user['city'],
      ':avatar_color' => $user['avatar_color'],
      ':created_at' => $user['created_at'],
    ]);
  }

  $ready = true;
}

function idor_demo_all_accounts(PDO $pdo): array {
  ensure_idor_demo_ready($pdo);
  return $pdo->query('SELECT id, username, password_plain, full_name, email, role_name, company, city FROM idor_users ORDER BY id ASC')->fetchAll();
}

function idor_demo_directory(PDO $pdo, ?string $query = null): array {
  ensure_idor_demo_ready($pdo);
  $sql = 'SELECT id, username, full_name, email, role_name, company, phone, city, avatar_color, created_at FROM idor_users';
  $params = [];
  $query = trim((string)$query);
  if ($query !== '') {
    $sql .= ' WHERE username LIKE :q OR full_name LIKE :q OR email LIKE :q OR company LIKE :q OR city LIKE :q OR CAST(id AS CHAR) LIKE :q';
    $params[':q'] = '%' . $query . '%';
  }
  $sql .= ' ORDER BY id ASC';
  $stmt = $pdo->prepare($sql);
  $stmt->execute($params);
  return $stmt->fetchAll();
}

function idor_demo_current_user(PDO $pdo): ?array {
  idor_demo_session_start();
  ensure_idor_demo_ready($pdo);
  $id = isset($_SESSION['idor_user_id']) ? (int)$_SESSION['idor_user_id'] : 0;
  if ($id <= 0) {
    return null;
  }
  return idor_demo_find_user_any($pdo, $id);
}

function idor_demo_login(PDO $pdo, string $username, string $password): ?array {
  idor_demo_session_start();
  ensure_idor_demo_ready($pdo);
  $stmt = $pdo->prepare('SELECT * FROM idor_users WHERE username = :username');
  $stmt->execute([':username' => trim($username)]);
  $user = $stmt->fetch();
  if (!$user || !hash_equals((string)$user['password_plain'], $password)) {
    return null;
  }
  $_SESSION['idor_user_id'] = (int)$user['id'];
  return idor_demo_find_user_any($pdo, (int)$user['id']);
}

function idor_demo_create_account(PDO $pdo, array $input, array &$errors): ?array {
  ensure_idor_demo_ready($pdo);
  $username = strtolower(trim((string)($input['username'] ?? '')));
  $password = (string)($input['password'] ?? '');
  $fullName = trim((string)($input['full_name'] ?? ''));
  $email = strtolower(trim((string)($input['email'] ?? '')));
  $company = trim((string)($input['company'] ?? ''));
  $phone = trim((string)($input['phone'] ?? ''));
  $city = trim((string)($input['city'] ?? ''));
  $bio = trim((string)($input['bio'] ?? ''));

  if (!preg_match('/^[a-z0-9_.-]{3,32}$/', $username)) {
    $errors[] = 'Username must be 3-32 characters and contain only letters, numbers, dot, underscore, or dash.';
  }
  if (strlen($password) < 4) {
    $errors[] = 'Password must be at least 4 characters.';
  }
  if ($fullName === '') {
    $errors[] = 'Full name is required.';
  }
  if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $errors[] = 'A valid email is required.';
  }
  if ($company === '') {
    $errors[] = 'Company is required.';
  }
  if ($city === '') {
    $errors[] = 'City is required.';
  }
  if ($bio === '') {
    $errors[] = 'Bio is required.';
  }

  $existsStmt = $pdo->prepare('SELECT COUNT(*) FROM idor_users WHERE username = :username OR email = :email');
  $existsStmt->execute([':username' => $username, ':email' => $email]);
  if ((int)$existsStmt->fetchColumn() > 0) {
    $errors[] = 'Username or email already exists.';
  }

  if ($errors) {
    return null;
  }

  $palette = idor_demo_avatar_palette();
  $avatarColor = $palette[array_rand($palette)];
  $insert = $pdo->prepare('INSERT INTO idor_users (username, password_plain, full_name, email, role_name, bio, company, phone, city, avatar_color)
    VALUES (:username, :password_plain, :full_name, :email, :role_name, :bio, :company, :phone, :city, :avatar_color)');
  $insert->execute([
    ':username' => $username,
    ':password_plain' => $password,
    ':full_name' => $fullName,
    ':email' => $email,
    ':role_name' => 'customer',
    ':bio' => $bio,
    ':company' => $company,
    ':phone' => $phone,
    ':city' => $city,
    ':avatar_color' => $avatarColor,
  ]);

  $id = (int)$pdo->lastInsertId();
  idor_demo_session_start();
  $_SESSION['idor_user_id'] = $id;
  return idor_demo_find_user_any($pdo, $id);
}

function idor_demo_logout(): void {
  idor_demo_session_start();
  unset($_SESSION['idor_user_id'], $_SESSION['idor_recent_profiles']);
}

function idor_demo_require_login(PDO $pdo): array {
  $user = idor_demo_current_user($pdo);
  if ($user) {
    return $user;
  }
  header('Location: /idor_login.php?next=' . rawurlencode((string)($_SERVER['REQUEST_URI'] ?? '/idor.php')));
  exit;
}

function idor_demo_find_user_any(PDO $pdo, int $userId): ?array {
  ensure_idor_demo_ready($pdo);
  $stmt = $pdo->prepare('SELECT id, username, full_name, email, role_name, bio, company, phone, city, avatar_color, created_at FROM idor_users WHERE id = :id');
  $stmt->execute([':id' => $userId]);
  $row = $stmt->fetch();
  return $row ?: null;
}

function idor_demo_find_user_for_view(PDO $pdo, int $targetId, array $viewer): ?array {
  if (($viewer['role_name'] ?? '') === 'admin' || (int)$viewer['id'] === $targetId) {
    return idor_demo_find_user_any($pdo, $targetId);
  }
  return null;
}

function idor_demo_stats(PDO $pdo): array {
  ensure_idor_demo_ready($pdo);
  $rows = $pdo->query('SELECT role_name, COUNT(*) AS c FROM idor_users GROUP BY role_name')->fetchAll();
  $roleCounts = ['customer' => 0, 'admin' => 0];
  foreach ($rows as $row) {
    $roleCounts[(string)$row['role_name']] = (int)$row['c'];
  }
  return [
    'total_accounts' => array_sum($roleCounts),
    'customers' => $roleCounts['customer'] ?? 0,
    'admins' => $roleCounts['admin'] ?? 0,
  ];
}

function idor_demo_track_recent_profile(array $profile): void {
  idor_demo_session_start();
  $items = $_SESSION['idor_recent_profiles'] ?? [];
  if (!is_array($items)) {
    $items = [];
  }
  $items = array_values(array_filter($items, static fn($item): bool => (int)($item['id'] ?? 0) !== (int)$profile['id']));
  array_unshift($items, [
    'id' => (int)$profile['id'],
    'username' => (string)$profile['username'],
    'full_name' => (string)$profile['full_name'],
    'company' => (string)$profile['company'],
    'viewed_at' => gmdate('c'),
  ]);
  $_SESSION['idor_recent_profiles'] = array_slice($items, 0, 6);
}

function idor_demo_recent_profiles(): array {
  idor_demo_session_start();
  $items = $_SESSION['idor_recent_profiles'] ?? [];
  return is_array($items) ? $items : [];
}

function idor_demo_write_log(array $event): void {
  $event['logged_at'] = gmdate('c');
  $payload = json_encode($event, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
  if ($payload === false) {
    return;
  }
  @file_put_contents(idor_demo_log_path(), $payload . PHP_EOL, FILE_APPEND | LOCK_EX);
}

function idor_demo_read_logs(int $limit = 200): array {
  $path = idor_demo_log_path();
  if (!is_file($path)) {
    return [];
  }
  $lines = @file($path, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
  if (!$lines) {
    return [];
  }
  $lines = array_slice($lines, -$limit);
  $items = [];
  foreach ($lines as $line) {
    $decoded = json_decode($line, true);
    if (is_array($decoded)) {
      $items[] = $decoded;
    }
  }
  return array_reverse($items);
}

function idor_demo_clear_logs(): void {
  $path = idor_demo_log_path();
  if (is_file($path)) {
    @unlink($path);
  }
}

function idor_demo_badge_for_role(string $role): string {
  return $role === 'admin' ? 'badge badge-admin' : 'badge';
}

function idor_demo_nav_class(string $current, string $target): string {
  return $current === $target ? 'nav-link active' : 'nav-link';
}

function idor_demo_initials(string $name): string {
  $parts = preg_split('/\s+/', trim($name)) ?: [];
  $initials = '';
  foreach ($parts as $part) {
    $initials .= strtoupper(substr($part, 0, 1));
    if (strlen($initials) >= 2) {
      break;
    }
  }
  return $initials !== '' ? $initials : 'U';
}

function idor_demo_render_header(?array $currentUser, string $subtitle, string $active = 'home'): void {
  ?>
<header class="site-header">
  <div class="container header-shell">
    <div class="brand-block">
      <div class="brand-row">
        <h1><a href="/idor.php">IDOR Web</a></h1>
        <?php if ($currentUser): ?>
          <span class="<?= e(idor_demo_badge_for_role((string)$currentUser['role_name'])) ?>"><?= e((string)$currentUser['role_name']) ?></span>
        <?php endif; ?>
      </div>
      <div class="muted"><?= e($subtitle) ?></div>
    </div>
    <nav class="nav nav-main">
      <a class="<?= e(idor_demo_nav_class($active, 'home')) ?>" href="/idor.php">Overview</a>
      <?php if ($currentUser): ?>
        <a class="<?= e(idor_demo_nav_class($active, 'profile')) ?>" href="/idor_profile.php">My profile</a>
        <a class="<?= e(idor_demo_nav_class($active, 'logs')) ?>" href="/idor_logs.php">Activity</a>
        <a class="<?= e(idor_demo_nav_class($active, 'logout')) ?>" href="/idor_logout.php">Sign out</a>
      <?php else: ?>
        <a class="<?= e(idor_demo_nav_class($active, 'login')) ?>" href="/idor_login.php">Sign in</a>
        <a class="<?= e(idor_demo_nav_class($active, 'register')) ?>" href="/idor_register.php">Create account</a>
        <a class="<?= e(idor_demo_nav_class($active, 'logs')) ?>" href="/idor_logs.php">Activity</a>
      <?php endif; ?>
    </nav>
  </div>
</header>
<?php
}
