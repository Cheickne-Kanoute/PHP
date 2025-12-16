<?php
session_start();
require ('actions/database.php');

if(isset($_POST['validate'])){
    if(!empty($_POST['email'])){
        $email = htmlspecialchars($_POST['email']);
        $confirme = 1;

        $checkIfUserExit = $pdo->prepare('SELECT * FROM users WHERE email = ?');
        $checkIfUserExit->execute([$email]);

        if($checkIfUserExit->rowCount() > 0){
            $user = $checkIfUserExit->fetch();

            if($user['confirme'] == $confirme){

                $_SESSION['auth'] = "true";
                $_SESSION['id'] = $user['id'];
                $_SESSION['email'] = $user['email'];
                $_SESSION['success'] = "Connexion reçu avec success";

                header('Location: ./index.php');

            }else{
                echo "Veuillez confirmé votre email";
            }

        }else{
            echo "L'utilisateur non trouvé";
        }
    }else{
        echo "Veuillez entrez votre email pour vous connecter";
    }
}
?>