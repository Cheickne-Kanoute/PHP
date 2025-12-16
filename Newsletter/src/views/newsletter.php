<?php
    require_once __DIR__ . '/../../src/controllers/admin_controller.php';
    if(!isset($_SESSION['auth']) && !isset($_SESSION['admin'])){
        header('Location: admin_login.php');
    }
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tableau de bord admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <br>
    <div class="container">
        <a href="newsletters.php">Retour</a>
        <?php
            if(isset($newsletter) && !empty($newsletter)){
                $stats = get_newsletter_stats($pdo, $newsletter['id']);
                echo '
                    <h1 class="text-center text-uppercase">'.$newsletter['sujet'].'</h1>
                    <p class="text-center">'.$newsletter['date_envoi'].'</</p>
                    <h6 class="w-75 p-3">'.$newsletter['message'].'</</h6>
                    <br>
                    <br>
                    <div class="stats d-flex gap-4">
                        <p class="lu">LU PAR '.$stats['total_lecture'].'</p>
                        <p class="lu">ENVOYEE A '.$stats['total_envoye'].'</p>
                    </div>
                ';
            }
        ?>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>