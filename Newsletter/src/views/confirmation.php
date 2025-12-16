<?php
  require_once __DIR__ . '/../../src/models/subscriber_model.php';

    if(!check_if_user_has_become_subscriber($_SESSION['confirme'])){
      header('Location: ../views/form_subscribe.php');
    }else{
      $_SESSION = [];
      session_destroy();
    }
?>

<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Confirmation d’inscription</title>
  <!-- Lien vers Bootstrap (CDN) -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

  <div class="container vh-100 d-flex justify-content-center align-items-center">
    <div class="card shadow-lg border-0 text-center p-5" style="max-width: 500px;">
      <div class="card-body">
        <!-- Icône de succès -->
        <div class="mb-3">
          <svg xmlns="http://www.w3.org/2000/svg" width="64" height="64" fill="#198754" class="bi bi-check-circle" viewBox="0 0 16 16">
            <path d="M8 15A7 7 0 1 0 8 1a7 7 0 0 0 0 14zm3.97-8.03a.75.75 0 0 1 1.08 1.04l-4.5 4.75a.75.75 0 0 1-1.08 0l-2.25-2.25a.75.75 0 0 1 1.08-1.04L8 10.44l3.97-3.47z"/>
          </svg>
        </div>

        <h2 class="mb-3">Inscription réussie !</h2>

        <!-- Message venant du contrôleur -->
        <p class="text-muted">Merci de vous être abonné à notre newsletter.</p>

        <!-- Bouton de retour -->
        <a href="/" class="btn btn-primary mt-3">
          <i class="bi bi-arrow-left"></i> Retour à l’accueil
        </a>
      </div>
    </div>
  </div>

  <!-- JS Bootstrap -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
