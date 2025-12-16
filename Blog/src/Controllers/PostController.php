<?php 
    require_once __DIR__ . '/../Models/Post.php';

    if (session_status() === PHP_SESSION_NONE) session_start();

    $post = new Post();
    $last_post = $post->get_last_post();
    
    // Initialiser les variables
    $article = null;
    $similar_articles = [];
    $categorie_name = null;
    $categorie_articles = [];
    $error_msg = null;
    $home_articles = $post->get_home_articles();

    // Détecter quelle page est en cours d'exécution
    $current_page = basename($_SERVER['PHP_SELF']);

    // Afficher un post (pour single.php)
    if($current_page == 'single.php'){
        if(isset($_GET['id']) && !empty($_GET['id'])){
            $id = $_GET['id'];
            $article = $post->get_article_by_id($id);
            $comments = $post->get_comments($id);

            if(!$article){
                $error_msg = "L'article demandé n'existe pas ou a été supprimé.";
            } else {
                // Récupérer les articles similaires (même catégorie)
                $similar_articles = $post->get_similar_articles($article['categorie'], $id, 2);
            }
        } else {
            $error_msg = "Aucun article spécifié. Veuillez sélectionner un article à consulter.";
        }
    }

    // recuperer les articles par categories (pour categorie.php)
    if($current_page == 'categorie.php'){
        if(isset($_GET['id']) && !empty($_GET['id'])){
            $id = $_GET['id'];
            $categorie_name = $post->get_categorie_name($id);
            
            if(!$categorie_name){
                $error_msg = "La catégorie demandée n'existe pas.";
            } else {
                $categorie_articles = $post->get_articles_by_categorie($categorie_name);

                if(empty($categorie_articles)){
                    $error_msg = "Aucun article disponible pour cette catégorie.";
                }
            }
        } else {
            $error_msg = "Aucune catégorie spécifiée. Veuillez sélectionner une catégorie à consulter.";
        }
    }

    // Recherche d'article
    $query = isset($_GET['query']) ? trim($_GET['query']) : '';
    $recherche = $query !== '' ? $post->search($query) : [];

    //Publier un commentaire
    if(isset($_POST['post_comment']) AND !empty($_POST['auteur']) AND !empty($_POST['contenu']) AND !empty($_POST['article_id'])){
        $article_id = htmlspecialchars($_POST['article_id']);
        $auteur = htmlspecialchars($_POST['auteur']);
        $contenu = htmlspecialchars($_POST['contenu']);

        $success = $post->publish_comment($article_id, $auteur, $contenu);

        if ($success) {
            $_SESSION['message'] = "Commentaire publié avec succès";
            $_SESSION['message_type'] = "success";
        } else {
            $_SESSION['message'] = "Erreur lors de la publication";
            $_SESSION['message_type'] = "danger";
        }

        header('Location: ../post/single.php?id='.$article_id.'');
        exit();
    }

?>