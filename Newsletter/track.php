<?php
require_once 'config/database.php'; // connexion PDO

if (isset($_GET['nl'], $_GET['email'])) {
    $newsletter_id = (int) $_GET['nl'];
    $email = $_GET['email'];

    // Mettre à jour la lecture
    $stmt = $pdo->prepare("
        UPDATE newsletter_stats
        SET ouvert = 1
        WHERE newsletter_id = ? AND email = ? AND ouvert = 0
    ");
    $stmt->execute([$newsletter_id, $email]);
}

// Retourner l'image 1x1
header('Content-Type: image/png');
readfile('src/assets/pixel.png');
exit;
