<?php
session_start();
require 'actions/database.php';

if(isset($_POST['Soumettre'])){
    if(empty($_POST['comment-text'])){
        $_SESSION['errorComment'] = "Le champ ne peut pas être vide !";
    }else{
        $comment = htmlspecialchars($_POST['comment-text']);
        $pseudo = $_SESSION['pseudo'];
        $questionId = $_GET['id'];

        $publishQuestion = $bdd->prepare("INSERT INTO commentaires (commentaire, publier_par, date, question_id) VALUES (?,?,now(),?)");
        $publishQuestion->execute(array(
            $comment,
            $pseudo,
            $questionId
        ));
    }
}