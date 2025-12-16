<?php
include './actions/database.php';
include './actions/signin_action.php';
?>

<!DOCTYPE html>
<html lang="fr">
<?php include'./includes/head.php' ?>
<body>
    <?php
    if (isset($_SESSION['success'])) {
        echo '<p style="color: green;">' . $_SESSION['success'] . '</p>';
        unset($_SESSION['success']);
    }
    if(isset($errormsg)){
        echo '<p>' .$errormsg . '</p>';
    }
    ?>
    <form class="contenair" method="POST" style="padding: 100px 20px; max-width: 500px; margin: auto;">
        <div class="mb-3">
            <label for="exampleInputEmail1" class="form-label">Pseudo</label>
            <input type="text" class="form-control" aria-describedby="emailHelp" name="pseudo">
        </div>
        <div class="mb-3">
            <label for="exampleInputPassword1" class="form-label">Password</label>
            <input type="password" class="form-control" name="password">
        </div>
        <button type="submit" class="btn btn-primary" name="validate">Se connecter</button>
        <br>
        <a href="signup.php"><p>Je n'ai pas de compte, je m'inscris</p></a>
    </form>
</body>
</html>