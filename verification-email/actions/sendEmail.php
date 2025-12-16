<?php
// Inclure directement les fichiers PHPMailer nécessaires
$rootPath = dirname(__DIR__);
require_once $rootPath . '/PHPMailer/class.phpmailer.php';
require_once $rootPath . '/PHPMailer/class.smtp.php';

function smtpmailer($to, $from, $from_name, $subject, $body)
{
    $mail = new PHPMailer();
    $mail->isSMTP();
    $mail->SMTPAuth = true; 
    $mail->SMTPSecure = 'ssl';
    $mail->Host = 'smtp.gmail.com';
    $mail->Port = 465;
    $mail->Username = 'cheickkanoute31@gmail.com';
    $mail->Password = ''; // ⚠️ pas ton vrai mot de passe Gmail
    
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
        echo "Email envoyé avec succès !";
        return true;
    }
}

// Vérifier que les variables nécessaires sont définies
if(isset($email) && isset($userInfos) && !empty($userInfos)) {
    $to   = $email;
    $from = 'cheickkanoute31@gmail.com';
    $name = 'Cheick Code';
    $subj = 'Email de confirmation';
    $msg  = 'Cliquez sur ce lien pour confirmer votre compte : http://localhost/verification-email/actions/verify_User_Confirmation.php?id=' . $userInfos['id'] . '&cle=' . $userInfos['cle'];
    
    smtpmailer($to, $from, $name, $subj, $msg);
} else {
    echo "Erreur : Variables manquantes pour l'envoi d'email";
}
?>

