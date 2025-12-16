<?php 

    require_once __DIR__ . '/../../config/database.php';
    require_once __DIR__ . '/../../src/models/subscriber_model.php';

    //verifier si le user a cliquer sur le button

    if(isset($_POST['validate'])){
        if(!empty(['email']) && !empty(['nom'])){

            $email = htmlspecialchars($_POST['email']);
            $nom = htmlspecialchars($_POST['nom']);

            //verifier si l'email existe deja

            if(checkIfUsersExist($email)){

                $message = "Ce email existe déja.";

            }else{

                //inserer l'abonné dans la base de données

                add_subscriber($email, $nom);

                // Les variables pour envoyer le mail de bienvenue
                $to   = $email;
                $from = 'cheickkanoute31@gmail.com';
                $name = 'Newsletter';
                $subj = 'Merci pour votre abonnement!';
                $msg  = 'Bonjour, vous avez été bien ajouté à la newsletter.';

                send_welcome_mail($to, $from, $name, $subj, $msg);

                $_SESSION['confirme'] = true;

                header('Location: ../views/confirmation.php');

            }

        }else{

            $message = "Veuillez remplir tous les champs";
        }
    }

    if(isset($_GET['id']) && !empty($_GET['id'])){

        $id = $_GET['id'];

        if(delete_subscriber($pdo, $id)){

            header('Location: ../views/unsubscribe_confirmation.php');

        }else{

            $message = "L'email n'existe pas!";

        }
    }


?>