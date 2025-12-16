<?php
include 'actions/database.php';

if(isset($_GET['q']) AND !empty($_GET['q'])){
    $query = $_GET['q'];

    $sql = $bdd->prepare("SELECT * FROM questions WHERE title LIKE ? OR content LIKE ?");
    $sql->execute([
        "%$query",
        "%$query"
    ]);

    if($sql->rowCount() > 0){
        $results = $sql->fetchAll();
    }else{
        $error = "Aucun resultat";
    }
}