<?php
$host = 'localhost'; $dbname = 'pre_vehicle_booking'; $username = 'root'; $password = '';
try {
  $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8mb4", $username, $password, [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
  ]);
} catch (PDOException $e) {
  exit("Database connection failed. Import database.sql and check includes/db.php settings.");
}
if (session_status() === PHP_SESSION_NONE) session_start();
?>