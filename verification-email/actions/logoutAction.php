<?php
    session_start();
    if(isset($_SESSION['auth'])){
        $_SESSION = array();
        session_destroy();
        header('Location: ../login.php');
    }else{
        echo "Vous n'êtes pas connecté";
    }
?>