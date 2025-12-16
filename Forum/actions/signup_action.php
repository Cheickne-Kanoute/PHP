<?php
session_start();
if(isset($_POST['validate'])){
    $pseudo = htmlspecialchars($_POST['pseudo']);
    $lastname = htmlspecialchars($_POST['lastname']);
    $firstname = htmlspecialchars($_POST['firstname']);
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    if(!empty($pseudo) && !empty($lastname) && !empty($firstname) && !empty($password)){
        try{
            $checkPseudo = $bdd->prepare('SELECT * FROM users WHERE pseudo = ?');             
            $checkPseudo->execute(array($pseudo));
            $userExists = $checkPseudo->rowCount() > 0;
            if ($userExists) {
                echo "<script>alert('Ce pseudo est déjà utilisé. Veuillez en choisir un autre.');</script>";
            }else{
                $req = $bdd->prepare(query: 'INSERT INTO users(pseudo, nom, prenom, password) VALUES(?, ?, ?, ?)');
                $req->execute(array($pseudo, $lastname, $firstname, $password));
                
                $getUserInfos = $bdd->prepare('SELECT id, nom, prenom, pseudo FROM users WHERE nom = ? AND prenom = ? AND pseudo = ?');
                $getUserInfos->execute(array(
                    $lastname,
                    $firstname,
                    $pseudo
                ));

                $usersInfos = $getUserInfos->fetch();

                $_SESSION['success'] = "Inscription réussie !";
                $_SESSION['auth'] = true;
                $_SESSION['id'] = $usersInfos['id'];
                $_SESSION['pseudo'] = $usersInfos['pseudo'];
                $_SESSION['lastname'] = $usersInfos['nom'];
                $_SESSION['firstname'] = $usersInfos['prenom'];
                header('Location: http://localhost/Forum/signin.php');
            }
        } catch(Exception $e) {
            die('Erreur : '.$e->getMessage());
        }
    }
}