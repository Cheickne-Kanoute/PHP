<?php
// Configuration sécurisée des sessions
if (session_status() === PHP_SESSION_NONE) {
    // Configuration sécurisée des sessions
    ini_set('session.cookie_httponly', 1);
    ini_set('session.cookie_secure', 1); // HTTPS uniquement
    ini_set('session.use_strict_mode', 1);
    session_start();
}

// Vérification de l'authentification
if(!isset($_SESSION['auth']) || $_SESSION['auth'] !== true){
    header('Location: ./login.php');
    exit(); // Important pour arrêter l'exécution
}
?>