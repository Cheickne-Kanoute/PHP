<?php 
    require_once __DIR__ . '/../../Controllers/AdminController.php';
    if (!isset($_SESSION['admin'])) {
        header("Location: ../user/login.php");
        exit();
    }
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Administration du Blog</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body {
            background-color: #f8f9fa;
        }
        .admin-container {
            margin-top: 20px;
        }
        .sidebar {
            background-color: #343a40;
            color: white;
            min-height: 100vh;
            padding-top: 20px;
        }
        .sidebar .nav-link {
            color: rgba(255, 255, 255, 0.8);
            padding: 10px 15px;
            margin: 5px 0;
            border-radius: 5px;
        }
        .sidebar .nav-link:hover, .sidebar .nav-link.active {
            background-color: #495057;
            color: white;
        }
        .content {
            padding: 20px;
        }
        .tab-pane {
            padding-top: 20px;
        }
        .card {
            box-shadow: 0 0.125rem 0.25rem rgba(0, 0, 0, 0.075);
            margin-bottom: 20px;
        }
        .action-buttons .btn {
            margin-right: 5px;
        }
        .article-preview {
            max-height: 200px;
            overflow: hidden;
            position: relative;
        }
        .article-preview::after {
            content: "";
            position: absolute;
            bottom: 0;
            left: 0;
            width: 100%;
            height: 40px;
            background: linear-gradient(transparent, white);
        }
    </style>
</head>
<body>
    <?php 
        if(isset($_SESSION['message'])){
            $msg = $_SESSION['message'];
            $type = isset($_SESSION['message_type']) ? $_SESSION['message_type'] : 'info';
            $alertClass = 'alert-info';
            if($type === 'success') $alertClass = 'alert-success';
            if($type === 'danger') $alertClass = 'alert-danger';

            echo '<div class="w-25 position-absolute bottom-0 end-0"><div class="alert '.$alertClass.' alert-dismissible fade show" role="alert">'
                .htmlspecialchars($msg, ENT_QUOTES).
                '<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>'
                .'</div></div>';

            unset($_SESSION['message']);
            if(isset($_SESSION['message_type'])) unset($_SESSION['message_type']);

        }
    ?>

    <div class="container-fluid">
        <div class="row admin-container">
            <!-- Sidebar -->
            <div class="col-md-3 col-lg-2 sidebar">
                <div class="d-flex flex-column align-items-center mb-4">
                    <h4>BONJOUR <?= strtoupper($_SESSION['admin']) ?></h4>
                </div>
                <ul class="nav flex-column">
                    <li class="nav-item">
                        <a class="nav-link active" href="#categories" data-bs-toggle="tab">
                            <i class="fas fa-folder me-2"></i>Catégories
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#articles" data-bs-toggle="tab">
                            <i class="fas fa-file-alt me-2"></i>Articles
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#statistiques" data-bs-toggle="tab">
                            <i class="fas fa-chart-bar me-2"></i>Statistiques
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="../../controllers/logout.php">
                            <i class="fas fa-chart-bar me-2"></i>Deconnexion
                        </a>
                    </li>
                </ul>
            </div>

            <!-- Main Content -->
            <div class="col-md-9 col-lg-10 content">
                <div class="tab-content">
                    <!-- Onglet Catégories -->
                    <div class="tab-pane fade show active" id="categories">
                        <div class="d-flex justify-content-between align-items-center mb-4">
                            <h2>Gestion des Catégories</h2>
                            <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addCategoryModal">
                                <i class="fas fa-plus me-1"></i>Nouvelle Catégorie
                            </button>
                        </div>
                        
                        <div class="row">
                            <?php
                                foreach ($categories as $categorie) {
                                    $count = isset($articles_count[$categorie['nom']]) ? $articles_count[$categorie['nom']] : 0;
                                    echo '
                                    <div class="col-md-6">
                                        <div class="card">
                                            <div class="card-header d-flex justify-content-between align-items-center">
                                                <h5 class="mb-0">' . htmlspecialchars($categorie['nom'], ENT_QUOTES, 'UTF-8') . '</h5>
                                                <div class="action-buttons">
                                                    <button class="btn btn-sm btn-outline-primary btn-modify-category" data-id="' . $categorie['id'] . '" data-nom="' . htmlspecialchars($categorie['nom'], ENT_QUOTES, 'UTF-8') . '" data-desc="' . htmlspecialchars($categorie['description'], ENT_QUOTES, 'UTF-8') . '" data-bs-toggle="modal" data-bs-target="#modifyCategoryModal">
                                                        <i class="fas fa-edit"></i>
                                                    </button>
                                                    <form method="post" class="d-inline delete-category-form" onsubmit="return confirm(' . "'Voulez-vous vraiment supprimer cette catégorie ?'" . ');">
                                                        <input type="hidden" name="categorie_id" value="' . $categorie['id'] . '">
                                                        <button type="submit" class="btn btn-sm btn-outline-danger" name="deleteCategorie">
                                                            <i class="fas fa-trash"></i>
                                                        </button>
                                                    </form>
                                                </div>
                                            </div>
                                            <div class="card-body">
                                                <p class="card-text">' . htmlspecialchars($categorie['description'], ENT_QUOTES, 'UTF-8') . '</p>
                                                <span class="badge bg-primary" id="article_per_categorie">' . $count . ' article' . ($count > 1 ? 's' : '') . '</span>
                                            </div>
                                        </div>
                                    </div>';
                                }
                            ?>
                        </div>
                    </div>

                    <!-- Onglet Articles -->
                    <div class="tab-pane fade" id="articles">
                        <div class="d-flex justify-content-between align-items-center mb-4">
                            <h2>Gestion des Articles</h2>
                            <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addArticleModal">
                                <i class="fas fa-plus me-1"></i>Nouvel Article
                            </button>
                        </div>
                        <div class="row">
                            <?php
                            if(!empty($articles)){
                                foreach ($articles as $article){
                                    echo '
                                        <div class="col-md-6 col-lg-4">
                                            <div class="card">
                                                <div class="card-body">
                                                    <h5 class="card-title">' . htmlspecialchars(substr($article['titre'], 0, 30), ENT_QUOTES, 'UTF-8') . '...'. '</h5>
                                                    <div class="article-preview mb-2">
                                                        <p class="card-text">' . htmlspecialchars(substr($article['contenu'],0, 90), ENT_QUOTES, 'UTF-8') . '</p>
                                                    </div>
                                                    <div class="d-flex justify-content-between align-items-center">
                                                        <span class="badge bg-secondary">' . htmlspecialchars($article['categorie'], ENT_QUOTES, 'UTF-8') . '</span>
                                                        <small class="text-muted">' . htmlspecialchars($article['date_pub'], ENT_QUOTES, 'UTF-8') . '</small>
                                                    </div>
                                                </div>
                                                <div class="card-footer">
                                                    <div class="action-buttons d-flex justify-content-between">
                                                        <button class="btn btn-sm btn-outline-primary btn-view-article" data-bs-toggle="modal" data-bs-target="#viewArticleModal" data-id="' . $article['id'] . '" data-titre="' . htmlspecialchars($article['titre'], ENT_QUOTES, 'UTF-8') . '" data-contenu="' . htmlspecialchars($article['contenu'], ENT_QUOTES, 'UTF-8') . '" data-categorie="' . htmlspecialchars($article['categorie'], ENT_QUOTES, 'UTF-8') . '" data-date_pub="' . htmlspecialchars($article['date_pub'], ENT_QUOTES, 'UTF-8') . '" data-thumbnail="' . (!empty($article['thumbnail']) ? htmlspecialchars($article['thumbnail'], ENT_QUOTES, 'UTF-8') : '') . '">
                                                            <i class="fas fa-eye me-1"></i>Voir
                                                        </button>
                                                        <div class="d-flex">
                                                            <button class="btn btn-sm btn-outline-warning btn-modify-article" data-bs-toggle="modal" data-bs-target="#modifyArticleModal" data-id="' . $article['id'] . '" data-titre="' . htmlspecialchars($article['titre'], ENT_QUOTES, 'UTF-8') . '" data-contenu="' . htmlspecialchars($article['contenu'], ENT_QUOTES, 'UTF-8') . '" data-categorie="' . htmlspecialchars($article['categorie'], ENT_QUOTES, 'UTF-8') . '" data-thumbnail="' . (!empty($article['thumbnail']) ? htmlspecialchars($article['thumbnail'], ENT_QUOTES, 'UTF-8') : '') . '">
                                                                <i class="fas fa-edit"></i>
                                                            </button>
                                                            <form method="post" onsubmit="return confirm(' . "'Voulez-vous vraiment supprimer cette catégorie ?'" . ');" >
                                                                <input type="hidden" name="article_id" value="' . $article['id'] . '">
                                                                <button class="btn btn-sm btn-outline-danger" name="delete_article">
                                                                    <i class="fas fa-trash"></i>
                                                                </button>
                                                            </form>    
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    ';
                                }
                            }else{
                                echo '<p class="text-danger text-center text-uppercase">Aucun article publié!</p>';
                            }
                            ?>
                        </div>
                    </div>

                    <!-- Onglet Statistiques -->
                    <div class="tab-pane fade" id="statistiques">
                        <h2>Statistiques du Blog</h2>
                        <div class="row mt-4">
                            <div class="col-md-3">
                                <div class="card text-white bg-primary">
                                    <div class="card-body">
                                        <div class="d-flex justify-content-between">
                                            <div>
                                                <h4><?= $total_articles['total_articles']?></h4>
                                                <p>Articles publiés</p>
                                            </div>
                                            <div class="align-self-center">
                                                <i class="fas fa-file-alt fa-2x"></i>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="card text-white bg-success">
                                    <div class="card-body">
                                        <div class="d-flex justify-content-between">
                                            <div>
                                                <h4><?= $total_categories['total_categories']?></h4>
                                                <p>Catégories</p>
                                            </div>
                                            <div class="align-self-center">
                                                <i class="fas fa-folder fa-2x"></i>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="card text-white bg-warning">
                                    <div class="card-body">
                                        <div class="d-flex justify-content-between">
                                            <div>
                                                <h4>1,254</h4>
                                                <p>Visiteurs ce mois</p>
                                            </div>
                                            <div class="align-self-center">
                                                <i class="fas fa-users fa-2x"></i>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal Ajouter Catégorie -->
    <div class="modal fade" id="addCategoryModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Ajouter une Catégorie</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <form method="post">
                        <div class="mb-3">
                            <label for="categoryName" class="form-label">Nom de la catégorie</label>
                            <input type="text" class="form-control" id="categoryName" placeholder="Entrez le nom de la catégorie" name="nom" required>
                        </div>
                        <div class="mb-3">
                            <label for="categoryDescription" class="form-label">Description</label>
                            <textarea class="form-control" id="categoryDescription" rows="3" placeholder="Description de la catégorie" name="description" required></textarea>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
                            <button type="submit" class="btn btn-primary" name="addCategorie">Enregistrer</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal Modifier Catégorie -->
    <div class="modal fade" id="modifyCategoryModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Modifier une  Catégorie</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <form method="post">
                        <div class="mb-3">
                            <label for="categoryName" class="form-label">Nom de la catégorie</label>
                            <input type="text" class="form-control" id="categoryName" placeholder="Entrez le nom de la catégorie" name="nommodif" required>
                        </div>
                        <div class="mb-3">
                            <label for="categoryDescription" class="form-label">Description</label>
                            <textarea class="form-control" id="categoryDescription" rows="3" placeholder="Description de la catégorie" name="descriptionmodif" required></textarea>
                        </div>
                        <input type="hidden" name="categorie_id" id="modifyCategorieId">
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
                            <button type="submit" class="btn btn-primary" name="modifyCategorie">Enregistrer</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal Ajouter Article -->
    <div class="modal fade" id="addArticleModal" tabindex="-1">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Ajouter un Article</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <form method="post" enctype="multipart/form-data">
                        <div class="mb-3">
                            <label for="articleTitle" class="form-label">Titre de l'article</label>
                            <input type="text" class="form-control" id="articleTitle" placeholder="Entrez le titre de l'article" required name="titre">
                        </div>
                        <div class="mb-3">
                            <label for="thumbnail" class="form-label">Miniature de l'article</label>
                            <input type="file" name="thumbnail" accept="image/*" id="thumbnail" required class="form-control">
                            <img id="preview" src="#" alt="Aperçu" style="display:none; width:150px; margin-top:10px; border-radius: 4px;">
                        </div>
                        <div class="mb-3">
                            <label for="articleCategory" class="form-label">Catégorie</label>
                            <select class="form-select" id="articleCategory" name="categorie" required>
                                <option selected>Sélectionnez une catégorie</option>
                                <?php 
                                foreach($categories as $categorie){
                                    echo'
                                        <option value="' . htmlspecialchars($categorie['nom'], ENT_QUOTES, 'UTF-8') . '">' . htmlspecialchars($categorie['nom'], ENT_QUOTES, 'UTF-8') . '</option>
                                    ';
                                }
                                ?>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label for="articleContent" class="form-label">Contenu</label>
                            <textarea class="form-control" id="articleContent" rows="10" placeholder="Contenu de l'article" name="contenu" required></textarea>
                        </div>
                        <div class="modal-footer">
                            <button type="submit" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
                            <button type="submit" class="btn btn-primary" name="publish_post">Publier</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal Modifier Article -->
    <div class="modal fade" id="modifyArticleModal" tabindex="-1">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">modifier un Article</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <form method="post" enctype="multipart/form-data">
                        <div class="mb-3">
                            <label for="modifyArticleTitle" class="form-label">Titre de l'article</label>
                            <input type="text" class="form-control" id="modifyArticleTitle" placeholder="Entrez le titre de l'article" required name="modiftitre">
                        </div>
                        <div class="mb-3">
                            <label for="modifyThumbnail" class="form-label">Miniature de l'article (optionnel - laissez vide pour conserver l'actuelle)</label>
                            <input type="file" name="modifthumbnail" accept="image/*" id="modifyThumbnail" class="form-control">
                            <img id="modifyPreview" src="#" alt="Aperçu" style="display:none; width:150px; margin-top:10px; border-radius: 4px;">
                            <div id="currentThumbnail" style="margin-top:10px;"></div>
                        </div>
                        <div class="mb-3">
                            <label for="modifyArticleCategory" class="form-label">Catégorie</label>
                            <select class="form-select" id="modifyArticleCategory" name="modifcategorie" required>
                                <option selected>Sélectionnez une catégorie</option>
                                <?php 
                                foreach($categories as $categorie){
                                    echo'
                                        <option value="' . htmlspecialchars($categorie['nom'], ENT_QUOTES, 'UTF-8') . '">' . htmlspecialchars($categorie['nom'], ENT_QUOTES, 'UTF-8') . '</option>
                                    ';
                                }
                                ?>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label for="modifyArticleContent" class="form-label">Contenu</label>
                            <textarea class="form-control" id="modifyArticleContent" rows="10" placeholder="Contenu de l'article" name="modifcontenu" required></textarea>
                        </div>
                        <input type="hidden" name="article_id" id="modifyArticleId">
                        <input type="hidden" name="current_thumbnail" id="currentThumbnailPath">
                        <div class="modal-footer">
                            <button type="submit" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
                            <button type="submit" class="btn btn-primary" name="modifyarticle">Publier</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal Voir Article -->
    <div class="modal fade" id="viewArticleModal" tabindex="-1">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Titre</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div id="viewArticleThumbnail" class="mb-3" style="display:none;">
                        <img id="viewThumbnailImg" src="" alt="Miniature" class="img-fluid rounded" style="max-height:300px; width:100%; object-fit:cover;">
                    </div>
                    <div class="d-flex justify-content-between mb-3">
                        <span class="badge bg-secondary">Categorie</span>
                        <small class="text-muted">date</small>
                    </div>
                    
                    <p>Contenu</p>
                    
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Fermer</button>
                    <button type="button" class="btn btn-primary btn-modify-article" id="viewModalModifyBtn" data-bs-toggle="modal" data-bs-target="#modifyArticleModal">
                        <i class="fas fa-edit me-1 btn-modify-article"></i>Modifier
                    </button>
                </div>
            </div>
        </div>
    </div>

    <script>
    document.querySelectorAll('.btn-modify-category').forEach(btn => {
        btn.addEventListener('click', function () {
            const id = this.dataset.id;
            const nom = this.dataset.nom;
            const desc = this.dataset.desc;
            document.getElementById('modifyCategorieId').value = id;
            document.querySelector('input[name="nommodif"]').value = nom;
            document.querySelector('textarea[name="descriptionmodif"]').value = desc;
        });
    });

    // Handler pour ouvrir le modal de modification d'article
    document.querySelectorAll('.btn-modify-article').forEach(btn => {
        btn.addEventListener('click', function () {
            const id = this.dataset.id;
            const titre = this.dataset.titre;
            const contenu = this.dataset.contenu;
            const categorie = this.dataset.categorie;
            const thumbnail = this.dataset.thumbnail || '';

            document.getElementById('modifyArticleId').value = id;
            document.getElementById('modifyArticleTitle').value = titre;
            document.getElementById('modifyArticleContent').value = contenu.replace(/<br\s*\/?>/gi, "\n");
            document.getElementById('modifyArticleCategory').value = categorie;
            document.getElementById('currentThumbnailPath').value = thumbnail;
            
            // Réinitialiser le champ file
            document.getElementById('modifyThumbnail').value = '';
            
            // Afficher la miniature actuelle
            const currentThumbnailDiv = document.getElementById('currentThumbnail');
            const modifyPreview = document.getElementById('modifyPreview');
            if (thumbnail) {
                currentThumbnailDiv.innerHTML = '<p class="text-muted small">Miniature actuelle :</p><img src="http://localhost/Blog/' + thumbnail + '" alt="Miniature actuelle" style="max-width:150px; border-radius:4px; border:1px solid #ddd;">';
                modifyPreview.style.display = 'none';
            } else {
                currentThumbnailDiv.innerHTML = '';
                modifyPreview.style.display = 'none';
            }
        });
    });

    // Prévisualisation de la nouvelle miniature
    document.getElementById("modifyThumbnail").addEventListener("change", function(event){
        let file = event.target.files[0];
        if(file){
            let url = URL.createObjectURL(file);
            let preview = document.getElementById("modifyPreview");
            preview.src = url;
            preview.style.display = "block";
            // Masquer la miniature actuelle si une nouvelle est sélectionnée
            document.getElementById("currentThumbnail").innerHTML = '<p class="text-muted small">Nouvelle miniature sélectionnée :</p>';
        }
    });

    document.querySelectorAll('.btn-view-article').forEach(btn => {
        btn.addEventListener('click', function () {
            const titre = this.dataset.titre;
            const contenu = this.dataset.contenu;
            const categorie = this.dataset.categorie;
            const date_pub = this.dataset.date_pub;
            const id = this.dataset.id;
            const thumbnail = this.dataset.thumbnail || '';

            // Insérer les valeurs dans le modal de visualisation
            const viewModal = document.getElementById('viewArticleModal');
            if(viewModal){
                // titre
                const titleEl = viewModal.querySelector('.modal-title');
                if(titleEl) titleEl.textContent = titre || 'Titre';
                // catégorie et date (première ligne)
                const badge = viewModal.querySelector('.modal-body .badge');
                if(badge) badge.textContent = categorie || '';
                const dateEl = viewModal.querySelector('.modal-body small.text-muted');
                if(dateEl) dateEl.textContent = date_pub || '';
                // contenu
                const contentP = viewModal.querySelector('.modal-body p');
                if(contentP) contentP.innerHTML = contenu || '';

                // Afficher la miniature
                const thumbnailDiv = document.getElementById('viewArticleThumbnail');
                const thumbnailImg = document.getElementById('viewThumbnailImg');
                if (thumbnail && thumbnailImg) {
                    thumbnailImg.src = 'http://localhost/Blog/' + thumbnail;
                    thumbnailDiv.style.display = 'block';
                } else {
                    thumbnailDiv.style.display = 'none';
                }

                // Préparer le bouton "Modifier" du modal Voir pour ouvrir le modal d'édition avec les bonnes données
                const modifyBtn = viewModal.querySelector('#viewModalModifyBtn');
                if(modifyBtn){
                    modifyBtn.dataset.id = id || '';
                    modifyBtn.dataset.titre = titre || '';
                    modifyBtn.dataset.contenu = contenu || '';
                    modifyBtn.dataset.categorie = categorie || '';
                    modifyBtn.dataset.thumbnail = thumbnail || '';
                }
            }
        });
    });

    // UPLOAD DE MINATURE

    document.getElementById("thumbnail").addEventListener("change", function(event){
        let file = event.target.files[0];
        if(file){
            let url = URL.createObjectURL(file);
            let preview = document.getElementById("preview");
            preview.src = url;
            preview.style.display = "block";
        }
    });

    </script>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>