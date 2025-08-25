<?php
// config.php
session_start();
date_default_timezone_set('Africa/Mogadishu');

$DB_HOST = 'localhost';
$DB_NAME = 'pos_system';
$DB_USER = 'root';
$DB_PASS = '';

try {
  $pdo = new PDO("mysql:host=$DB_HOST;dbname=$DB_NAME;charset=utf8mb4", $DB_USER, $DB_PASS, [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
  ]);
} catch (Exception $e) {
  die('DB Connect Error: ' . $e->getMessage());
}

function is_logged_in() {
  return isset($_SESSION['user_id']);
}
?>
