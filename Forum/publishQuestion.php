<?php
include 'actions/database.php';
include 'actions/publishQuestionAction.php';
if(!isset($_SESSION['auth'])){
    header('Location: http://localhost/Forum/signin.php');
    exit();
}
?>

<!DOCTYPE html>
<html lang="fr">
<?php include'./includes/head.php' ?>
<body>

    <?php include 'includes/navbar.php' ?>
    <?php
        if(isset($errormsg)){
            echo '<p style="color:red; margin-top: 20px" class="text-center">' . $errormsg .'</p>';
        }
    ?>

    <form class="contenair" method="POST" style="padding: 50px 20px; max-width: 500px; margin: auto;">
        <div class="mb-3">
            <label for="exampleInputEmail1" class="form-label">Titre de la question</label>
            <input type="text" class="form-control" aria-describedby="emailHelp" name="title">
        </div>
        <div class="mb-3">
            <label for="exampleInputEmail1" class="form-label">Description de la question</label>
            <textarea class="form-control" aria-describedby="emailHelp" name="description"></textarea>
        </div>
        <div class="mb-3">
            <label for="exampleInputEmail1" class="form-label">Contenu de la question</label>
            <textarea class="form-control" aria-describedby="emailHelp" name="content"></textarea>
        </div>
        <button type="submit" class="btn btn-primary" name="validate">Publier la question</button>
    </form>
</body>
</html>