<?php
declare(strict_types=1);
$id = isset($_GET['id']) ? '?id=' . rawurlencode((string)$_GET['id']) : '';
header('Location: /idor_profile.php' . $id);
exit;
