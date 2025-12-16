<?php
session_start();
include 'actions/database.php';

$getAllQuestions = $bdd->prepare(query: 'SELECT * FROM questions ORDER BY question_id DESC');
$getAllQuestions->execute();

if($getAllQuestions->rowCount() > 0){
    $questions = $getAllQuestions->fetchAll();
}else{
    $error = "Aucune Question trouvée.";
}