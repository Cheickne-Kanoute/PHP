<?php 
    require_once __DIR__ . '/../../config/database.php';

    $nom = "admin";
    $email = "kanoutecheickne31@gmail.com";
    $mdp = password_hash(12345678, PASSWORD_DEFAULT);

    $insert_admin = $pdo->prepare('INSERT INTO users (nom, email, is_admin, mdp) VALUES (?, ?, 1, ?)');
    $insert_admin->execute([$nom, $email, $mdp]);

?>