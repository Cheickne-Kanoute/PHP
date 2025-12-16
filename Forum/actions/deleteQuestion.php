<?php
session_start();
include 'database.php';
if(isset($_GET['id']) AND !empty($_GET['id'])){
    $questionId = $_GET['id'];

    $getquestion = $bdd->prepare('SELECT * FROM questions WHERE question_id = ?');
    $getquestion->execute([$questionId]);

    if($getquestion->rowCount() > 0){
        $question = $getquestion->fetch();

        $deleteQuestion = $bdd->prepare('DELETE FROM questions WHERE question_id = ?');
        $deleteQuestion->execute(array($questionId));
        $_SESSION['delete_succes'] = "Question suprimée";
        header('Location: ../mes_questions.php');
    }else{
        $error = "Question introuvable.";
    }
}else{
    $error = "Identifiant invalide.";
}