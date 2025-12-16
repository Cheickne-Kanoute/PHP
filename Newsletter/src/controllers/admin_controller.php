<?php 

    require_once __DIR__ . '/../../src/models/admin_model.php';

    //recuperer tous les abonnés
    $users = show_all_users($pdo);

    if(isset($_POST['validate'])){

        if(!empty($_POST['sujet']) && !empty($_POST['message'])){

            // Les variables pour envoyer le mail de bienvenue
            $from = 'cheickkanoute31@gmail.com';
            $name = 'Newsletter';
            $subj = htmlspecialchars($_POST['sujet']);
            $message = nl2br(htmlspecialchars(string: $_POST['message']));
            
            //sauvegarder dans la base
            save_newslettters($subj, $message, $pdo);
            $newsletter_id = $pdo->lastInsertId();

            foreach($users as $user){

                if($user['email'] !== "kanoutecheickne31@gmail.com"){

                    $id = $user['id'];
                    $prenom = ucfirst($user['nom']);
                    $unsubscribe_link = "http://localhost/newsletter/src/controllers/subscriber_controller.php?id=" . $id;

                    $tracking_url = "http://localhost/newsletter/track.php?nl={$newsletter_id}&email=" . urlencode($user['email']);
                    $message_with_tracking = $message . '<img src="'.$tracking_url.'" width="1" height="1" alt="" style="display:none;">';

                    $msg = "Bonjour $prenom,<br>" . $message_with_tracking . '<br><br>Cliquer ici pour vous désabonner : <a href="' . $unsubscribe_link . '">Se désabonner</a>';

                    send_newslettters($user['email'], $from, $name, $subj, $msg);

                    // Enregistrer les statistiques
                    save_stats($pdo, $newsletter_id, $id, $user['email']);

                    sleep(2);
                }

            }

            $message = "Newsletter envoyée avec succès à " . count($users)-1 . " utilisateurs.";

        }else{

            $message = "Veuillez remplir tous les champs";
  
        }
    }

    // recuperer toutes les newsletters
    $newsletters = get_all_newsletter($pdo);

    if(isset($_GET['id'])){
        
        $id = $_GET['id'];

        $newsletter = get_newsletter($pdo, $id);

        if(!$newsletter){

            echo "le newsletter n'existe pas!";

        }

    }

    //suppression de newsletter
    if(isset($_GET['delete'])){
        
        $id = $_GET['delete'];

        if(delete_newsletter($pdo, $id)){

            header('Location: newsletters.php?msg=Newsletter supprimée avec succès.');
            exit();

        }else{

            header('Location: newsletters.php?msg=Erreur lors de la suppression.');
            exit();

        }

    }

    // connexion admin
    if(isset($_POST['login'])){

        if(!empty($_POST['email']) && !empty($_POST['mdp'])){

            $email = $_POST['email'];
            $mdp = $_POST['mdp'];

            if(check_if_user_is_admin($pdo, $email, $mdp)){

                $_SESSION['auth'] = true;
                $_SESSION['admin'] = true;
                header('Location: ./dashbord.php');

            }else{

                $message = "Incorrect, veuillez reessayer!";

            }

        }
        
    }

    // Deconnexion admin

    if(isset($_GET['logout'])){

        if($_SESSION['auth'] == true && $_SESSION['admin'] == true){

            $session = [];
            session_destroy();
            header('Location: ../views/admin_login.php');

        }
    }

?>