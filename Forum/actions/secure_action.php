<?php
if(!isset($_SESSION['auth'])){
    header('Location: http://localhost/Forum/signin.php');
    exit();
}