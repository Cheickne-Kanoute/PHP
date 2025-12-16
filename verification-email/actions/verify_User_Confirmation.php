<?php
session_start();
require_once 'database.php';

// Vérifier que les paramètres GET sont présents
if(isset($_GET['id']) && isset($_GET['cle'])) {
    $user_id = htmlspecialchars($_GET['id']);
    $user_key = htmlspecialchars($_GET['cle']);
    
    // Vérifier si l'utilisateur existe avec cette clé
    $checkUser = $pdo->prepare('SELECT id, confirme FROM users WHERE id = ? AND cle = ?');
    $checkUser->execute([$user_id, $user_key]);
    
    if($checkUser->rowCount() > 0){

        $user = $checkUser->fetch();

        if($user['confirme'] == 0){
            //modifier la valeur du champs confirme
            $confirmeUser = $pdo->prepare('UPDATE users SET confirme = ? WHERE id = ?');
            $confirmeUser->execute([1, $user_id]);

            $_SESSION['success_msg'] = "L'utilisateur a été verifié avec succès";
        
            //rediriger le user vers la page de connexion
            header ( 'Location: ../login.php');
        }else{
            echo "L'utilisateur est déja verifié";
        }

    }else{
        echo "Le user n'existe pas";
    }
}else{
    echo "Veuillez verifier vos parametres";
}
?>