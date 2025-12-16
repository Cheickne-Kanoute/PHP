<?php
include 'actions/database.php';

$questionId = $_GET['id'];
$getComments = $bdd->prepare("SELECT * FROM commentaires WHERE question_id = ? ORDER BY commentaire_id DESC");
$getComments->execute(params: array($questionId));

if($getComments->rowCount() > 0){
    $comments = $getComments->fetchAll();
}else{
    $errorcomm = "Aucun commentaire pour le moment";
}