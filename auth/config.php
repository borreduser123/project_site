<?php
declare(strict_types=1);
session_start();

$DB_HOST = "localhost";
$DB_NAME = "DB_NAME";
$DB_USER = "DB_USER";
$DB_PASS = "DB_PASS";

$pdo = new PDO(
  "mysql:host=$DB_HOST;dbname=$DB_NAME;charset=utf8mb4",
  $DB_USER,
  $DB_PASS,
  [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]
);

function is_logged_in(): bool {
  return !empty($_SESSION['user_id']);
}

function csrf_token(): string {
  if (empty($_SESSION['csrf'])) {
    $_SESSION['csrf'] = bin2hex(random_bytes(32));
  }
  return $_SESSION['csrf'];
}

function csrf_check(): void {
  if (!hash_equals($_SESSION['csrf'] ?? '', $_POST['csrf'] ?? '')) {
    http_response_code(400);
    exit('Bad CSRF');
  }
}