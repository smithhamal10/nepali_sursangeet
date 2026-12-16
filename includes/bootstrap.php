<?php
declare(strict_types=1);
session_start();
$configFile = __DIR__ . '/../config/config.php';
if (!file_exists($configFile)) {
    http_response_code(500);
    exit('Configuration missing. Copy config/config.example.php to config/config.php.');
}
require_once $configFile;

function db(): PDO {
    static $pdo = null;
    if ($pdo === null) {
        $dsn = 'mysql:host=' . DB_HOST . ';dbname=' . DB_NAME . ';charset=utf8mb4';
        $pdo = new PDO($dsn, DB_USER, DB_PASS, [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false
        ]);
    }
    return $pdo;
}
function e(?string $value): string { return htmlspecialchars($value ?? '', ENT_QUOTES, 'UTF-8'); }
function user(): ?array { return $_SESSION['user'] ?? null; }
function enforce_single_session(): void {
 if (empty($_SESSION['user']['id']) || empty($_SESSION['login_token'])) return;
 try {
  $q=db()->prepare('SELECT session_token FROM users WHERE id=?'); $q->execute([$_SESSION['user']['id']]); $token=$q->fetchColumn();
  if (!$token || !hash_equals((string)$token,(string)$_SESSION['login_token'])) {
   $_SESSION=[]; session_destroy(); header('Location: '.BASE_URL.'/login.php?session=expired'); exit;
  }
 } catch(Throwable $e) { http_response_code(503); exit('Session verification unavailable.'); }
}
enforce_single_session();
function logged_in(): bool { return user() !== null; }
function require_login(): void {
    if (!logged_in()) { header('Location: ' . BASE_URL . '/login.php'); exit; }
}
function is_admin(): bool { return logged_in() && user()['role'] === 'admin'; }
function require_admin(): void { require_login(); if (!is_admin()) { http_response_code(403); exit('Forbidden'); } }
function premium_active(array $u): bool {
    return !empty($u['premium_until']) && strtotime($u['premium_until']) > time();
}
function trial_active(array $u): bool {
    return strtotime($u['trial_started_at'] . ' +7 days') > time();
}
function can_listen(array $u): bool { return premium_active($u) || trial_active($u); }
function refresh_user(): void {
    if (logged_in()) {
        $q = db()->prepare('SELECT id,name,email,role,trial_started_at,premium_until FROM users WHERE id=?');
        $q->execute([user()['id']]);
        $fresh = $q->fetch();
        if ($fresh) $_SESSION['user'] = $fresh;
    }
}
function csrf_token(): string {
    if (empty($_SESSION['csrf'])) $_SESSION['csrf'] = bin2hex(random_bytes(32));
    return $_SESSION['csrf'];
}
function check_csrf(): void {
    if (!hash_equals($_SESSION['csrf'] ?? '', $_POST['csrf'] ?? '')) {
        http_response_code(419); exit('Invalid security token. Refresh and try again.');
    }
}
