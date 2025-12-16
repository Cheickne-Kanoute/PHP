<?php
session_start();

$getUsersQuestions = $bdd->prepare('SELECT * FROM questions WHERE user_id = ? ORDER BY question_id DESC');
$getUsersQuestions->execute(array($_SESSION['id']));

if($getUsersQuestions->rowCount() > 0){
    $UsersQuestions = $getUsersQuestions->fetchAll();
}else{
    $errormsg = "Vous n'avaz publié aucune question";
}