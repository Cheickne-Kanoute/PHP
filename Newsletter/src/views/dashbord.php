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

        <div class="d-flex justify-content-between mb-5">
        <h1>Tableau de bord admin</h1>
        <div>
            <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#exampleModal">
                Envoyer une newsletter
            </button>
            <a href="newsletters.php" class="btn btn-primary">Mes newsletters</a>
            <a href="../controllers/admin_controller.php?logout" class="btn btn-primary">Deconnexion</a>
        </div>
        </div>
        <?php
            if(isset($message)){
                echo '
                    <div class="toast show position-absolute bottom-0 end-0 m-3" role="alert" aria-live="assertive" aria-atomic="true">
                        <div class="toast-header">
                            <strong class="me-auto">Notification</strong>
                            <button type="button" class="btn-close" data-bs-dismiss="toast" aria-label="Close"></button>
                        </div>
                        <div class="toast-body">
                            '.$message.'
                        </div>
                    </div>
                ';
            }
        ?>

        <table class="table table-hover">
            <thead>
                <tr>
                    <th scope="col">ID</th>
                    <th scope="col">NOM</th>
                    <th scope="col">EMAIL</th>
                </tr>
            </thead>
            <tbody>
                <?php 
                    foreach($users as $user){
                        echo '<tr>';
                        echo '<td scope="row">'.htmlspecialchars($user['id']).'</td>';
                        echo '<td>' .htmlspecialchars($user['nom']).'</td>';
                        echo '<td>' .htmlspecialchars($user['email']).'</td>';
                        echo '<tr>';
                    }
                ?>
                
            </tbody>
        </table>

        <!-- Modal de création de newsletter -->
        <form method="POST">
        <div class="modal fade" id="exampleModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
            <div class="modal-dialog">
            <div class="modal-content">

                <div class="modal-header">
                <h1 class="modal-title fs-5" id="exampleModalLabel">Nouvelle Newsletter</h1>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fermer"></button>
                </div>

                <div class="modal-body">
                <div class="mb-3">
                    <label for="sujet" class="col-form-label">Sujet</label>
                    <input type="text" class="form-control" name="sujet" id="sujet" required>
                </div>

                <div class="mb-3">
                    <label for="message" class="col-form-label">Message</label>
                    <textarea class="form-control" name="message" id="message" required></textarea>
                </div>
                </div>

                <div class="modal-footer">
                <button type="submit" class="btn btn-primary" name="validate">Envoyer</button>
                </div>

            </div>
            </div>
        </div>
        </form>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>