<?php 
require_once __DIR__ . '/../Models/admin.php';

$database = new Database();
$conn = $database->connect();

$password = '12345';
$hashedPassword = password_hash($password, PASSWORD_DEFAULT);

$query = "INSERT INTO admins (username, password) VALUES (:username, :password)";
$stmt = $conn->prepare($query);
$stmt->execute([
    ':username' => 'admin',
    ':password' => $hashedPassword
]);