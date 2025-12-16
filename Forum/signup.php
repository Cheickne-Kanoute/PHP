<?php
include './actions/database.php';
include './actions/signup_action.php';
?>

<!DOCTYPE html>
<html lang="fr">
<?php include'./includes/head.php' ?>
<body>
    <form class="contenair" method="POST" style="padding: 100px 20px; max-width: 500px; margin: auto;">
        <div class="mb-3">
            <label for="exampleInputEmail1" class="form-label">Pseudo</label>
            <input type="text" class="form-control" aria-describedby="emailHelp" name="pseudo">
        </div>
        <div class="mb-3">
            <label for="exampleInputEmail1" class="form-label">Nom</label>
            <input type="text" class="form-control" aria-describedby="emailHelp" name="lastname">
        </div>
        <div class="mb-3">
            <label for="exampleInputEmail1" class="form-label">Prenom</label>
            <input type="text" class="form-control" aria-describedby="emailHelp" name="firstname">
        </div>
        <div class="mb-3">
            <label for="exampleInputPassword1" class="form-label">Password</label>
            <input type="password" class="form-control" name="password">
        </div>
        <button type="submit" class="btn btn-primary" name="validate">S'inscrire</button>
        <br>
        <a href="signin.php"><p>J'ai deja un compte, je me connecte</p></a>
    </form>
</body>
</html>