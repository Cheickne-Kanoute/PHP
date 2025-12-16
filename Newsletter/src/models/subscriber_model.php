<?php 

require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../vendor/mail.php';

//ajouter un nouveau abonné
function add_subscriber($email, $nom){

    global $pdo;

    try{

        $insertUser = $pdo->prepare('INSERT INTO users (nom, email) VALUES (?, ?)');
        $insertUser->execute([$nom, $email]);
        return true;


    }catch(PDOException $e){

        return false;

    }
}

// supprimer un abonné
function delete_subscriber($pdo, $id){

    $delete_subscriber = $pdo->prepare('DELETE FROM users WHERE id = ?');
    $delete_subscriber->execute([$id]);
    return $delete_subscriber->rowCount() > 0;

}

// verifier si l'email existe deja
function checkIfUsersExist($email){

    global $pdo;

    $checkIfUsersExist = $pdo->prepare('SELECT  COUNT(*) FROM users WHERE email = ?');
    $checkIfUsersExist->execute([$email]);
    return $checkIfUsersExist->fetchColumn() > 0;

}

//Envoyer un mail de bienvenue à l'abonné
function send_welcome_mail($to, $from, $name, $subj, $msg){
    
    smtpmailer($to,$from, $name ,$subj, $msg);

}

// Verifier si le user peut acceder à la page de connexion
function check_if_user_has_become_subscriber($session){

    if(isset($session)){
        return $session;
    }

}

?>