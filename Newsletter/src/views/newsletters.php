<?php
    require_once __DIR__ . '/../../src/controllers/admin_controller.php';
    if(!isset($_SESSION['auth']) && !isset($_SESSION['admin'])){
        header('Location: admin_login.php');
    }
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mes newsletter</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <br>
    <?php
        if(isset($_GET['msg'])){
            $msg = $_GET['msg'];
        }

        if(isset($msg)){
            echo '
                <div class="toast show position-absolute bottom-0 end-0 m-3" role="alert" aria-live="assertive" aria-atomic="true">
                    <div class="toast-header">
                        <strong class="me-auto">Notification</strong>
                        <button type="button" class="btn-close" data-bs-dismiss="toast" aria-label="Close"></button>
                    </div>
                    <div class="toast-body">
                        '.$msg.'
                    </div>
                </div>
            ';
        }
    ?>
    <div class="container">
        <div class="d-flex justify-content-between mb-5">
        <h1>Tableau de bord admin</h1>
        <div>
            <a href="dashbord.php" class="btn btn-primary">Dashbord</a>
        </div>
        </div>

        <div style="grid-template-columns: 1fr 1fr 1fr;" class="d-grid gap-3">
            <?php 
                if(isset($newsletters)){
                    foreach($newsletters as $newsletter){
                        $stats = get_newsletter_stats($pdo, $newsletter['id']);
                        echo '
                            <div class="card" style="width: 100%;">
                                <div class="card-body">
                                    <h5 class="card-title">'.$newsletter['sujet'].'</h5>
                                    <h6 class="card-subtitle mb-2 text-body-secondary">'.$newsletter['date_envoi'].'</h6>
                                    <a href="http://localhost/newsletter/src/views/newsletter.php?id='.$newsletter['id'].'" class="card-link">Voir</a>
                                    <a href="http://localhost/newsletter/src/views/newsletters.php?delete='.$newsletter['id'].'" class="card-link">Supprimer</a>
                                    <br><br>
                                    <div class="stats d-flex gap-4">
                                        <p class="lu">LU PAR '.$stats['total_lecture'].'</p>
                                        <p class="lu">ENVOYEE A '.$stats['total_envoye'].'</p>
                                    </div>
                                </div>
                            </div>
                        ';
                    }
                }
            ?>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>