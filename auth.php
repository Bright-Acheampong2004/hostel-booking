<?php
if (session_status() === PHP_SESSION_NONE) session_start();
function require_login(): void { if (empty($_SESSION['user_id'])) { header('Location:login.php'); exit; } }
function require_role(string $role): void { require_login(); if (($_SESSION['role'] ?? '') !== $role) { http_response_code(403); exit('Access denied.'); } }
function e($v): string { return htmlspecialchars((string)$v, ENT_QUOTES, 'UTF-8'); }
function csrf_token(): string { if (empty($_SESSION['csrf_token'])) $_SESSION['csrf_token']=bin2hex(random_bytes(32)); return $_SESSION['csrf_token']; }
function verify_csrf(): void { if (!hash_equals($_SESSION['csrf_token'] ?? '', $_POST['csrf_token'] ?? '')) { http_response_code(419); exit('Invalid form token. Refresh and try again.'); } }
