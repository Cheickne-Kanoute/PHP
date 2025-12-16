<?php 

require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../vendor/mail.php';

//REcuperer les abonnés
function show_all_users($pdo){

    $get_all_users = $pdo->prepare('SELECT * FROM users');
    $get_all_users->execute();

    return $get_all_users->fetchAll();

}

//Envoyer la newsletter 
function send_newslettters($to, $from, $name, $subj, $msg){

    smtpmailer($to,$from, $name ,$subj, $msg);

}

//Sauvegarder la newsletter
function save_newslettters($sujet, $message, $pdo){

    $today = date("Y-m-d H:i:s");

    $save_newsletter = $pdo->prepare("INSERT INTO newsletter_emails (sujet, message, date_envoi) VALUES (?, ?, ?)");
    $save_newsletter->execute([$sujet, $message, $today]);

}

// Enregistrer les statisques
function save_stats($pdo, $newsletter_id, $subscriber_id, $subscriber_email){

    $stmt = $pdo->prepare("INSERT INTO newsletter_stats (newsletter_id, user_id, email, ouvert) VALUES (?, ?, ?, 0)");
    $stmt->execute([$newsletter_id, $subscriber_id, $subscriber_email]);

}

//recuperer les statistiques
function get_newsletter_stats($pdo, $newsletter_id) {
    $stmt = $pdo->prepare("
        SELECT 
            COUNT(*) AS total_envoye,
            SUM(ouvert) AS total_lecture
        FROM newsletter_stats
        WHERE newsletter_id = ?
    ");
    $stmt->execute([$newsletter_id]);
    $result = $stmt->fetch(PDO::FETCH_ASSOC);

    // Retourner 0 si aucune donnée
    return [
        'total_envoye' => (int) ($result['total_envoye'] ?? 0),
        'total_lecture' => (int) ($result['total_lecture'] ?? 0)
    ];
}


//recuperer toutes les newsletter
function get_all_newsletter($pdo){

    $get_all_newsletter = $pdo->prepare('SELECT * FROM newsletter_emails');
    $get_all_newsletter->execute();
    return $get_all_newsletter->fetchAll();

}

//recuperer un newsletter par id
function get_newsletter($pdo, $id){

    $newsletter = $pdo->prepare('SELECT * FROM newsletter_emails WHERE id = ?');
    $newsletter->execute([$id]);
    return $newsletter->fetch();

}

//suprimer un newsletter

function delete_newsletter($pdo, $id){
    
    $newsletter = $pdo->prepare('DELETE FROM newsletter_emails WHERE id = ?');
    $newsletter->execute([$id]);

    return $newsletter->rowCount() > 0; 

}

// recuperer le user par email
function get_user_by_email($pdo, $email){

    $get_user = $pdo->prepare('SELECT * FROM users WHERE email = ?');
    $user = $get_user->execute([$email]);
    return $get_user->fetch(PDO::FETCH_ASSOC);

}

// Connexion admin
function check_if_user_is_admin($pdo, $email, $mdp){

    $user = get_user_by_email($pdo,$email);

    if(!empty($user)){
        if($email == $user['email'] && password_verify($mdp, $user['mdp'])){
            return true;
        }else{
            return false;
        }
    }

}


?>