<?php
// Inclure directement les fichiers PHPMailer nécessaires

require_once __DIR__ . '/../../Newsletter/vendor/PHPMailer/class.phpmailer.php';
require_once __DIR__ . '/../../Newsletter/vendor/PHPMailer/class.smtp.php';

function smtpmailer($to, $from, $from_name, $subject, $body)
{
    $mail = new PHPMailer();
    $mail->isSMTP();
    $mail->SMTPAuth = true; 
    $mail->SMTPSecure = 'ssl';
    $mail->Host = 'smtp.gmail.com';
    $mail->Port = 465;
    $mail->Username = 'cheickkanoute31@gmail.com';
    $mail->Password = 'arko cvol vbfu fxwf'; // ⚠️ pas ton vrai mot de passe Gmail
    $mail->CharSet = 'UTF-8';
    
    $mail->isHTML(true);
    $mail->From = $from;
    $mail->FromName = $from_name;
    $mail->AddAddress($to);
    $mail->Subject = $subject;
    $mail->Body = $body;
    
    if(!$mail->Send()) {
        echo "Une erreur est survenue lors de l'envoi du mail : " . $mail->ErrorInfo;
        return false;
    } else {
        return true;
    }
}

// Vérifier que les variables nécessaires sont définies
// if(isset($email) && isset($userInfos) && !empty($userInfos)) {
//     $to   = $email;
//     $from = 'cheickkanoute31@gmail.com';
//     $name = 'Cheick Code';
//     $subj = 'Merci pour votre abonnement!';
//     $msg  = 'Bonjour, vous avez été bien ajouté à la newsletter.';
    
//     smtpmailer($to, $from, $name, $subj, $msg);
// } else {
//     echo "Erreur : Variables manquantes pour l'envoi d'email";
// }
?>

