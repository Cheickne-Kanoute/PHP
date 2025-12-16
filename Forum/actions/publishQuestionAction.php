<?php
session_start();
require 'actions/database.php';

if(isset($_POST['validate'])){
    $title = htmlspecialchars($_POST['title']);
    $description = htmlspecialchars($_POST['description']);
    $content = htmlspecialchars($_POST['content']);

    if(!empty($title) AND !empty($description) AND !empty($content)){
        $auteur = $_SESSION['pseudo'];
        $user_id = $_SESSION['id'];

        $insertQuestion = $bdd->prepare("INSERT INTO questions (title, description, content, auteur, date, user_id) VALUES (?, ?, ?, ?, NOW(), ?)");
        $insertQuestion->execute(array(
            $title,
            $description,
            $content,
            $auteur,
            $user_id
        ));
        $_SESSION['succes'] = "Votre question a été bien publiée !";
        header('Location: http://localhost/Forum/mes_questions.php');
    }else{
        $errormsg = "Veillez remplir tous les champs !";
    }
}
?>