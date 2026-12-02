<?php
declare(strict_types=1);
if (session_status() !== PHP_SESSION_ACTIVE) {
  session_set_cookie_params(['httponly'=>true,'samesite'=>'Lax','secure'=>!empty($_SERVER['HTTPS'])]);
  session_start();
}
require_once __DIR__.'/../config/database.php';
function h($v): string { return htmlspecialchars((string)$v, ENT_QUOTES, 'UTF-8'); }
function currentUser(): ?array { return $_SESSION['user'] ?? null; }
function requireLogin(): void { if (!currentUser()) { header('Location: login.php'); exit; } }
function requireAdmin(): void { if (!currentUser() || currentUser()['role'] !== 'Admin') { http_response_code(403); exit('403 - Admin access required'); } }
function csrfToken(): string { if(empty($_SESSION['csrf'])) $_SESSION['csrf']=bin2hex(random_bytes(32)); return $_SESSION['csrf']; }
function verifyCsrf(): void { if(!hash_equals($_SESSION['csrf'] ?? '', $_POST['csrf'] ?? ($_SERVER['HTTP_X_CSRF_TOKEN'] ?? ''))) { http_response_code(419); exit('Invalid request token. Refresh and try again.'); } }
function jsonOut($data, int $code=200): never { http_response_code($code); header('Content-Type: application/json; charset=utf-8'); echo json_encode($data); exit; }
function requestJson(): array { $d=json_decode(file_get_contents('php://input'),true); return is_array($d)?$d:$_POST; }
function expireBookings(PDO $pdo): void {
 $pdo->exec("UPDATE bookings SET status='Expired' WHERE status='Pending' AND expires_at IS NOT NULL AND expires_at < NOW()");
}
db();
