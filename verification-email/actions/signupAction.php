<?php
require ('actions/database.php');
if(isset($_POST['validate'])){
    if(!empty($_POST['email'])){

        $email = htmlspecialchars($_POST['email']);
        $user_key = rand(1000000, 9000000);

        //check if the email is already in the database

        $getUserInfos = $pdo->prepare('SELECT id, cle FROM users WHERE email = ?');
        $getUserInfos->execute([$email]);

        if($getUserInfos->rowCount() > 0){
            echo "Cet email est déjà utilisé";
        }else{
            $insertUser = $pdo->prepare('INSERT INTO users (email, confirme, cle) VALUES (?, 0, ?)');
            $insertUser->execute([$email, $user_key]);

            $getUserInfos = $pdo->prepare('SELECT id, cle FROM users WHERE email = ?');
            $getUserInfos->execute([$email]);

            if($getUserInfos->rowCount() > 0){
                $userInfos = $getUserInfos->fetch();
            }

            // Inclure et exécuter l'envoi d'email
            require_once 'sendEmail.php';
                
            echo "un mail de confirmation vous a été envoyé par email!";
        }
    }else{
        $error_msg = "Veuillez entrer votre email";
    }
}


?>