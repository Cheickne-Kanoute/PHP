<?php
    require_once __DIR__ . '/../Models/admin.php';
    if (session_status() === PHP_SESSION_NONE) session_start();
    
    $admin = new admin();
    $total_articles = $admin->get_published_articles();
    $total_categories = $admin->get_total_categories();
    $categories = $admin->get_all_categories();
    $articles = $admin->get_all_articles();
    $articles_per_categorie = $admin->get_total_article_per_categorie();
    $articles_count = [];
    foreach ($articles_per_categorie as $row) {
        $articles_count[$row['categorie']] = $row['total_articles'];
    }

    if (isset($_POST['login'])) {
        $admin = new Admin();
        $username = $_POST['username'];
        $password = $_POST['password'];

        $user = $admin->login($username, $password);

        if ($user) {
            $_SESSION['admin'] = $user['username'];
            
            header("Location: ../user/dashbord.php");
            exit();
        } else {
            $msg = "Nom d'utilisateur ou mot de passe incorrect.";
        }
    }

    if(isset($_POST['addCategorie'])){
        if(!empty($_POST['nom']) && !empty($_POST['description'])){
            $admin = new admin();
            $nom = $_POST['nom'];
            $description = $_POST['description'];
            
            $result = $admin->add_categorie($nom, $description);
            $_SESSION['message'] = $result['message'];
            $_SESSION['message_type'] = $result['status'] ? 'success' : 'danger';
        } else {
            $_SESSION['message'] = 'Tous les champs sont requis.';
            $_SESSION['message_type'] = 'danger';
        }
        header('Location: ../user/dashbord.php');
        exit();
    }

    // Modifier une categorie
    if (isset($_POST['modifyCategorie'])) {
        if (!empty($_POST['categorie_id']) && !empty($_POST['nommodif']) && !empty($_POST['descriptionmodif'])) {
            $id = intval($_POST['categorie_id']);
            $nom = $_POST['nommodif'];
            $description = $_POST['descriptionmodif'];

            $admin = new Admin();
            $success = $admin->update_categorie($id, $nom, $description);
            $_SESSION['message'] = $success ? 'Catégorie modifiée avec succès ✅' : 'Erreur lors de la modification ❌';
            $_SESSION['message_type'] = $success ? 'success' : 'danger';
        } else {
            $_SESSION['message'] = 'Tous les champs sont requis.';
            $_SESSION['message_type'] = 'danger';
        }
        header('Location: ../user/dashbord.php');
        exit();
    }

    // Supprimer une categorie
    if (isset($_POST['deleteCategorie'])) {
        if (!empty($_POST['categorie_id'])) {
            $id = intval($_POST['categorie_id']);
            $admin = new Admin();
            $success = $admin->delete_categorie($id);
            $_SESSION['message'] = $success ? 'Catégorie supprimée ✅' : 'Erreur lors de la suppression (peut-être des articles liés) ❌';
            $_SESSION['message_type'] = $success ? 'success' : 'danger';
        } else {
            $_SESSION['message'] = 'ID de catégorie manquant.';
            $_SESSION['message_type'] = 'danger';
        }
        header('Location: ../user/dashbord.php');
        exit();
    }
    
    // Publier une article
    if(isset($_POST['publish_post'])){
        if(!empty($_POST['titre']) && !empty($_POST['categorie']) && !empty($_POST['contenu'])){
            $titre = $_POST['titre'];
            $categorie = $_POST['categorie'];
            $contenu = $_POST['contenu'];
            $date = new DateTime();
            $now = $date->format("Y-m-d H:i:s");
            $thumbnailPath = null;

            // Vérifier si un fichier a été uploadé (obligatoire)
            if (!isset($_FILES['thumbnail']) || $_FILES['thumbnail']['error'] !== UPLOAD_ERR_OK) {
                $errorMessages = [
                    UPLOAD_ERR_INI_SIZE => "Le fichier dépasse la taille maximale autorisée par le serveur",
                    UPLOAD_ERR_FORM_SIZE => "Le fichier dépasse la taille maximale autorisée par le formulaire",
                    UPLOAD_ERR_PARTIAL => "Le fichier n'a été que partiellement uploadé",
                    UPLOAD_ERR_NO_FILE => "Veuillez sélectionner une miniature pour l'article",
                    UPLOAD_ERR_NO_TMP_DIR => "Dossier temporaire manquant",
                    UPLOAD_ERR_CANT_WRITE => "Échec de l'écriture du fichier sur le disque",
                    UPLOAD_ERR_EXTENSION => "Une extension PHP a arrêté l'upload du fichier"
                ];
                $fileError = isset($_FILES['thumbnail']) ? $_FILES['thumbnail']['error'] : UPLOAD_ERR_NO_FILE;
                $_SESSION['message'] = isset($errorMessages[$fileError]) ? $errorMessages[$fileError] : "Erreur lors de l'upload du fichier. Veuillez sélectionner une miniature.";
                $_SESSION['message_type'] = "danger";
                header("Location: ../user/dashbord.php");
                exit();
            }

            // Le fichier est présent, procéder à l'upload
            $fileName = $_FILES['thumbnail']['name'];
            $tmpName = $_FILES['thumbnail']['tmp_name'];
            $fileSize = $_FILES['thumbnail']['size'];
            $ext = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));

            $allowed = ['jpg', 'jpeg', 'png', 'webp'];
            $maxFileSize = 5 * 1024 * 1024; // 5MB

            // Vérifier le format
            if (!in_array($ext, $allowed)) {
                $_SESSION['message'] = "Format d'image non supporté. Formats acceptés : JPG, JPEG, PNG, WEBP";
                $_SESSION['message_type'] = "danger";
                header("Location: ../user/dashbord.php");
                exit();
            }

            // Vérifier la taille
            if ($fileSize > $maxFileSize) {
                $_SESSION['message'] = "Le fichier est trop volumineux. Taille maximale : 5MB";
                $_SESSION['message_type'] = "danger";
                header("Location: ../user/dashbord.php");
                exit();
            }

            // Créer le dossier s'il n'existe pas
            $uploadDir = __DIR__ . "/../../uploads/thumbs/";
            if (!is_dir($uploadDir)) {
                if (!mkdir($uploadDir, 0755, true)) {
                    $_SESSION['message'] = "Impossible de créer le dossier d'upload";
                    $_SESSION['message_type'] = "danger";
                    header("Location: ../user/dashbord.php");
                    exit();
                }
            }

            // Générer un nom unique
            $newName = uniqid('thumb_', true) . '.' . $ext;
            $absolutePath = $uploadDir . $newName;

            // Déplacer le fichier
            if (!move_uploaded_file($tmpName, $absolutePath)) {
                $_SESSION['message'] = "Erreur : impossible d'uploader le fichier. Vérifiez les permissions du dossier.";
                $_SESSION['message_type'] = "danger";
                header("Location: ../user/dashbord.php");
                exit();
            }

            // Chemin RELATIF pour la base de données (toujours défini maintenant)
            $thumbnailPath = "uploads/thumbs/" . $newName;

            // Vérifier que thumbnailPath est défini avant d'insérer
            if (empty($thumbnailPath)) {
                $_SESSION['message'] = "Erreur : la miniature est requise pour publier un article";
                $_SESSION['message_type'] = "danger";
                header("Location: ../user/dashbord.php");
                exit();
            }

            try {
                $admin = new admin();
                $success = $admin->publish_post($titre, $contenu, $categorie, $now, $thumbnailPath);

                if($success){
                    $_SESSION['message'] = "Article publié avec succès ✅";
                    $_SESSION['message_type'] = "success";
                    header("Location: ../user/dashbord.php");
                    exit();
                }else{
                    $_SESSION['message'] = "Impossible de publier l'article. Réessayez.";
                    $_SESSION['message_type'] = "danger";
                    header("Location: ../user/dashbord.php");
                    exit();
                }
            } catch (Exception $e) {
                $_SESSION['message'] = "Erreur : " . $e->getMessage();
                $_SESSION['message_type'] = "danger";
                header("Location: ../user/dashbord.php");
                exit();
            }
        }else{
            $_SESSION['message'] = "Tous les champs sont requis";
            $_SESSION['message_type'] = "danger";
            header("Location: ../user/dashbord.php");
            exit();
        }
    }

    // Modifier une article
    if (isset($_POST['modifyarticle'])) {
        if (!empty($_POST['article_id']) && !empty($_POST['modiftitre']) && !empty($_POST['modifcategorie']) && !empty($_POST['modifcontenu'])) {
            $id = intval($_POST['article_id']);
            $titre = $_POST['modiftitre'];
            $categorie = $_POST['modifcategorie'];
            $contenu = $_POST['modifcontenu'];
            $date = new DateTime();
            $now = $date->format("Y-m-d H:i:s");
            $currentThumbnail = !empty($_POST['current_thumbnail']) ? $_POST['current_thumbnail'] : null;
            $thumbnailPath = null; // Par défaut, ne pas modifier la miniature

            // Si une nouvelle miniature est uploadée
            if (isset($_FILES['modifthumbnail']) && 
                !empty($_FILES['modifthumbnail']['name']) && 
                $_FILES['modifthumbnail']['error'] === UPLOAD_ERR_OK &&
                $_FILES['modifthumbnail']['size'] > 0) {
                $fileName = $_FILES['modifthumbnail']['name'];
                $tmpName = $_FILES['modifthumbnail']['tmp_name'];
                $fileSize = $_FILES['modifthumbnail']['size'];
                $ext = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));

                $allowed = ['jpg', 'jpeg', 'png', 'webp'];
                $maxFileSize = 5 * 1024 * 1024; // 5MB

                // Vérifier le format
                if (!in_array($ext, $allowed)) {
                    $_SESSION['message'] = "Format d'image non supporté. Formats acceptés : JPG, JPEG, PNG, WEBP";
                    $_SESSION['message_type'] = "danger";
                    header("Location: ../user/dashbord.php");
                    exit();
                }

                // Vérifier la taille
                if ($fileSize > $maxFileSize) {
                    $_SESSION['message'] = "Le fichier est trop volumineux. Taille maximale : 5MB";
                    $_SESSION['message_type'] = "danger";
                    header("Location: ../user/dashbord.php");
                    exit();
                }

                // Créer le dossier s'il n'existe pas
                $uploadDir = __DIR__ . "/../../uploads/thumbs/";
                if (!is_dir($uploadDir)) {
                    if (!mkdir($uploadDir, 0755, true)) {
                        $_SESSION['message'] = "Impossible de créer le dossier d'upload";
                        $_SESSION['message_type'] = "danger";
                        header("Location: ../user/dashbord.php");
                        exit();
                    }
                }

                // Générer un nom unique
                $newName = uniqid('thumb_', true) . '.' . $ext;
                $absolutePath = $uploadDir . $newName;

                // Déplacer le fichier
                if (!move_uploaded_file($tmpName, $absolutePath)) {
                    $_SESSION['message'] = "Erreur : impossible d'uploader le fichier. Vérifiez les permissions du dossier.";
                    $_SESSION['message_type'] = "danger";
                    header("Location: ../user/dashbord.php");
                    exit();
                }

                // Supprimer l'ancienne miniature si elle existe
                if ($currentThumbnail && file_exists(__DIR__ . "/../../" . $currentThumbnail)) {
                    @unlink(__DIR__ . "/../../" . $currentThumbnail);
                }

                // Nouveau chemin pour la base de données
                $thumbnailPath = "uploads/thumbs/" . $newName;
            }

            $admin = new Admin();
            // Passer null si aucune nouvelle miniature n'est fournie (pour garder l'ancienne)
            // Passer le nouveau chemin si une nouvelle miniature est uploadée
            try {
                $success = $admin->update_article($id, $titre, $contenu, $categorie, $now, $thumbnailPath);
                
                if ($success) {
                    if ($thumbnailPath !== null) {
                        $_SESSION['message'] = 'Article modifié avec succès ✅ (miniature mise à jour)';
                    } else {
                        $_SESSION['message'] = 'Article modifié avec succès ✅';
                    }
                    $_SESSION['message_type'] = 'success';
                } else {
                    $_SESSION['message'] = 'Erreur lors de la modification ❌';
                    $_SESSION['message_type'] = 'danger';
                }
            } catch (Exception $e) {
                $_SESSION['message'] = 'Erreur : ' . $e->getMessage();
                $_SESSION['message_type'] = 'danger';
            }
        } else {
            $_SESSION['message'] = 'Tous les champs sont requis.';
            $_SESSION['message_type'] = 'danger';
        }
        header('Location: ../user/dashbord.php');
        exit();
    }

    // Supprimer une article
    if (isset($_POST['delete_article'])) {
        if (!empty($_POST['article_id'])) {
            $id = intval($_POST['article_id']);
            $admin = new Admin();
            $success = $admin->delete_article($id);
            $_SESSION['message'] = $success ? 'Article supprimée ✅' : 'Erreur lors de la suppression ❌';
            $_SESSION['message_type'] = $success ? 'success' : 'danger';
        } else {
            $_SESSION['message'] = 'ID de catégorie manquant.';
            $_SESSION['message_type'] = 'danger';
        }
        header('Location: ../user/dashbord.php');
        exit();
    }
    
?>