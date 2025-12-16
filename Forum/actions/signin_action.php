<?php
session_start();
if(isset($_POST['validate'])){
    $pseudo = htmlspecialchars($_POST['pseudo']);
    $password = htmlspecialchars($_POST['password']);

    if(!empty($pseudo) AND !empty($password)){
        $checkifuserexists = $bdd->prepare('SELECT * FROM users WHERE pseudo = ?');
        $checkifuserexists->execute(array($pseudo));
        if($checkifuserexists->rowCount() > 0){
            $usersInfos = $checkifuserexists->fetch();
            if(password_verify($password, $usersInfos['password'])){
                $_SESSION['auth'] = true;
                $_SESSION['id'] = $usersInfos['id'];
                $_SESSION['pseudo'] = $usersInfos['pseudo'];
                $_SESSION['lastname'] = $usersInfos['nom'];
                $_SESSION['firstname'] = $usersInfos['prenom'];
                header('Location: http://localhost/Forum/index.php');
            }else{
                $errormsg = "Mot de passe incorect";
            }
        }else{
            $errormsg = "Pseudo inccorect";
        }
    }else{
        $errormsg = "Veillez remplir tous les champs";
    }
}