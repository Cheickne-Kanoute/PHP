<?php 
    require_once __DIR__ . '/../../Controllers/AdminController.php';
    require_once __DIR__ . '/../../Controllers/PostController.php';
?>
 
 <!doctype html>
<html lang="fr">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= isset($article) && $article ? htmlspecialchars($article['titre']) : 'Article introuvable - CKAN BLOG' ?></title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="/css/style.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css">
  <style>
    .blog-header-logo {
    font-family: "Playfair Display", Georgia, "Times New Roman", serif/*rtl:Amiri, Georgia, "Times New Roman", serif*/;
    font-size: 2.25rem;
    }

    .blog-header-logo:hover {
    text-decoration: none;
    }

    h1, h2, h3, h4, h5, h6 {
    font-family: "Playfair Display", Georgia, "Times New Roman", serif/*rtl:Amiri, Georgia, "Times New Roman", serif*/;
    }

    .flex-auto {
    flex: 0 0 auto;
    }

    .h-250 { height: 250px; }
    @media (min-width: 768px) {
    .h-md-250 { height: 250px; }
    }

    /* Pagination */
    .blog-pagination {
    margin-bottom: 4rem;
    }

    /*
    * Blog posts
    */
    .blog-post {
    margin-bottom: 4rem;
    }
    .blog-post-meta {
    margin-bottom: 1.25rem;
    color: #727272;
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

              echo '<div class="w-25 position-fixed bottom-0 end-0 z-3"><div class="alert '.$alertClass.' alert-dismissible fade show" role="alert">'
                  .htmlspecialchars($msg, ENT_QUOTES).
                  '<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>'
                  .'</div></div>';

              unset($_SESSION['message']);
              if(isset($_SESSION['message_type'])) unset($_SESSION['message_type']);

          }
        ?>  

    <svg xmlns="http://www.w3.org/2000/svg" class="d-none">
      <symbol id="check2" viewBox="0 0 16 16">
        <path
          d="M13.854 3.646a.5.5 0 0 1 0 .708l-7 7a.5.5 0 0 1-.708 0l-3.5-3.5a.5.5 0 1 1 .708-.708L6.5 10.293l6.646-6.647a.5.5 0 0 1 .708 0z"
        ></path>
      </symbol>
      <symbol id="circle-half" viewBox="0 0 16 16">
        <path
          d="M8 15A7 7 0 1 0 8 1v14zm0 1A8 8 0 1 1 8 0a8 8 0 0 1 0 16z"
        ></path>
      </symbol>
      <symbol id="moon-stars-fill" viewBox="0 0 16 16">
        <path
          d="M6 .278a.768.768 0 0 1 .08.858 7.208 7.208 0 0 0-.878 3.46c0 4.021 3.278 7.277 7.318 7.277.527 0 1.04-.055 1.533-.16a.787.787 0 0 1 .81.316.733.733 0 0 1-.031.893A8.349 8.349 0 0 1 8.344 16C3.734 16 0 12.286 0 7.71 0 4.266 2.114 1.312 5.124.06A.752.752 0 0 1 6 .278z"
        ></path>
        <path
          d="M10.794 3.148a.217.217 0 0 1 .412 0l.387 1.162c.173.518.579.924 1.097 1.097l1.162.387a.217.217 0 0 1 0 .412l-1.162.387a1.734 1.734 0 0 0-1.097 1.097l-.387 1.162a.217.217 0 0 1-.412 0l-.387-1.162A1.734 1.734 0 0 0 9.31 6.593l-1.162-.387a.217.217 0 0 1 0-.412l1.162-.387a1.734 1.734 0 0 0 1.097-1.097l.387-1.162zM13.863.099a.145.145 0 0 1 .274 0l.258.774c.115.346.386.617.732.732l.774.258a.145.145 0 0 1 0 .274l-.774.258a1.156 1.156 0 0 0-.732.732l-.258.774a.145.145 0 0 1-.274 0l-.258-.774a1.156 1.156 0 0 0-.732-.732l-.774-.258a.145.145 0 0 1 0-.274l.774-.258c.346-.115.617-.386.732-.732L13.863.1z"
        ></path>
      </symbol>
      <symbol id="sun-fill" viewBox="0 0 16 16">
        <path
          d="M8 12a4 4 0 1 0 0-8 4 4 0 0 0 0 8zM8 0a.5.5 0 0 1 .5.5v2a.5.5 0 0 1-1 0v-2A.5.5 0 0 1 8 0zm0 13a.5.5 0 0 1 .5.5v2a.5.5 0 0 1-1 0v-2A.5.5 0 0 1 8 13zm8-5a.5.5 0 0 1-.5.5h-2a.5.5 0 0 1 0-1h2a.5.5 0 0 1 .5.5zM3 8a.5.5 0 0 1-.5.5h-2a.5.5 0 0 1 0-1h2A.5.5 0 0 1 3 8zm10.657-5.657a.5.5 0 0 1 0 .707l-1.414 1.415a.5.5 0 1 1-.707-.708l1.414-1.414a.5.5 0 0 1 .707 0zm-9.193 9.193a.5.5 0 0 1 0 .707L3.05 13.657a.5.5 0 0 1-.707-.707l1.414-1.414a.5.5 0 0 1 .707 0zm9.193 2.121a.5.5 0 0 1-.707 0l-1.414-1.414a.5.5 0 0 1 .707-.707l1.414 1.414a.5.5 0 0 1 0 .707zM4.464 4.465a.5.5 0 0 1-.707 0L2.343 3.05a.5.5 0 1 1 .707-.707l1.414 1.414a.5.5 0 0 1 0 .708z"
        ></path>
      </symbol>
    </svg>
    <svg xmlns="http://www.w3.org/2000/svg" class="d-none">
      <symbol
        id="aperture"
        fill="none"
        stroke="currentColor"
        stroke-linecap="round"
        stroke-linejoin="round"
        stroke-width="2"
        viewBox="0 0 24 24"
      >
        <circle cx="12" cy="12" r="10"></circle>
        <path
          d="M14.31 8l5.74 9.94M9.69 8h11.48M7.38 12l5.74-9.94M9.69 16L3.95 6.06M14.31 16H2.83m13.79-4l-5.74 9.94"
        ></path>
      </symbol>
      <symbol id="cart" viewBox="0 0 16 16">
        <path
          d="M0 1.5A.5.5 0 0 1 .5 1H2a.5.5 0 0 1 .485.379L2.89 3H14.5a.5.5 0 0 1 .49.598l-1 5a.5.5 0 0 1-.465.401l-9.397.472L4.415 11H13a.5.5 0 0 1 0 1H4a.5.5 0 0 1-.491-.408L2.01 3.607 1.61 2H.5a.5.5 0 0 1-.5-.5zM3.102 4l.84 4.479 9.144-.459L13.89 4H3.102zM5 12a2 2 0 1 0 0 4 2 2 0 0 0 0-4zm7 0a2 2 0 1 0 0 4 2 2 0 0 0 0-4zm-7 1a1 1 0 1 1 0 2 1 1 0 0 1 0-2zm7 0a1 1 0 1 1 0 2 1 1 0 0 1 0-2z"
        ></path>
      </symbol>
      <symbol id="chevron-right" viewBox="0 0 16 16">
        <path
          fill-rule="evenodd"
          d="M4.646 1.646a.5.5 0 0 1 .708 0l6 6a.5.5 0 0 1 0 .708l-6 6a.5.5 0 0 1-.708-.708L10.293 8 4.646 2.354a.5.5 0 0 1 0-.708z"
        ></path>
      </symbol>
    </svg>
    <div class="container">
      <header class="border-bottom lh-1 py-3">
        <div class="row flex-nowrap justify-content-between align-items-center">
          <div class="col-4 pt-1">
            <a class="link-secondary" href="#newsletter">S'abonner</a>
          </div>
          <div class="col-4 text-center">
            <a
              class="blog-header-logo text-body-emphasis text-decoration-none"
              href="http://localhost/Blog/public/index.php"
              >Ckan</a
            >
          </div>
          <div class="col-4 d-flex justify-content-end align-items-center">
            <a class="link-secondary" href="recherche.php" aria-label="Search">
              <svg
                xmlns="http://www.w3.org/2000/svg"
                width="20"
                height="20"
                fill="none"
                stroke="currentColor"
                stroke-linecap="round"
                stroke-linejoin="round"
                stroke-width="2"
                class="mx-3"
                role="img"
                viewBox="0 0 24 24"
              >
                <title>Search</title>
                <circle cx="10.5" cy="10.5" r="7.5"></circle>
                <path d="M21 21l-5.2-5.2"></path>
              </svg>
            </a>
          </div>
        </div>
      </header>
      <div class="nav-scroller py-1 mb-3 border-bottom">
        <nav class="nav nav-underline justify-content-between">
          <?php 
            foreach($categories as $categorie){
              echo '<a class="nav-item nav-link link-body-emphasis" href="http://localhost/Blog/src/Views/post/categorie.php?id='.$categorie['id'].'">'.$categorie['nom'].'</a>';
            }
          ?>
        </nav>
      </div>
    </div>
    <main>
        <?php if(isset($error_msg) && $error_msg): ?>
            <div class="container p-5">
                <p><?= htmlspecialchars($error_msg) ?></p>
            </div>
        <?php else: ?>
        <?php  
          $url = "http://localhost/Blog/src/Views/post/single.php?id=" . $article['id'];
          $titre = urlencode($article['titre']);
        ?>
            <div class="container p-5">
                <?php
                  $thumbnailUrl = !empty($article['thumbnail']) ? 'http://localhost/Blog/' . htmlspecialchars($article['thumbnail'], ENT_QUOTES, 'UTF-8') : '';
                  if (!empty($thumbnailUrl)) {
                    echo '<img src="' . $thumbnailUrl . '" alt="' . htmlspecialchars($article['titre'], ENT_QUOTES, 'UTF-8') . '" class="w-75 m-auto d-block" style="height:450px; object-fit: cover; border-radius: 8px;">';
                  } else {
                    echo '<div class="bg-secondary w-75 m-auto" style="height:450px;"></div>';
                  }
                ?>
                <br>
                <h1 class="text-center w-75 m-auto"><?= htmlspecialchars($article['titre']) ?></h1>
                <div class="d-flex justify-content-between w-50 m-auto mt-2">
                  <p class="text-center">Publié le <?= htmlspecialchars($article['date_pub']) ?></p>
                  <div class="icons d-flex gap-4">
                    <p class="">Partager sur</p>
                    <a href="https://api.whatsapp.com/send?text=Bonjour j'ai publier un nouveau article: <?= $url ?>" target="_blank"><i class="fa-brands fa-whatsapp text-black fs-5"></i></a>
                  </div>
                </div>
                <br>
                <p class="content"><?= strip_tags($article['contenu'], '<p><br><strong><em><h1><h2><ul><li><img>') ?></p>
            </div>

            <!-- Formulaire de commentaires -->
            <div class="container w-50">
              <form method="post">
                <input type="hidden" name="article_id" value="<?= $article['id'] ?>">
                <div class="input-group mb-3">
                  <span class="input-group-text">Nom</span>
                  <input type="text" class="form-control" name="auteur" required>
                </div>
                <div class="input-group mb-3">
                  <span class="input-group-text">Message</span>
                  <textarea class="form-control" name="contenu" required></textarea>
                </div>
                <input class="btn btn-primary" type="submit" value="Envoyer" name="post_comment">
              </form>
            </div>
            <br><br>

<div class="container my-4">
    <?php if (!empty($comments)) : ?>
        <div id="commentSlider" class="carousel slide" data-bs-ride="carousel">

            <div class="carousel-inner">
                <?php foreach ($comments as $index => $c): ?>
                    <div class="carousel-item <?= $index === 0 ? 'active' : '' ?>">
                        <div class="d-flex justify-content-center align-items-center">
                            <div class="text-center p-3 border rounded bg-light shadow-sm" style="max-width:700px; width:100%;">
                                <h5 class="fw-bold mb-2"><?= htmlspecialchars($c['auteur']) ?></h5>
                                <p class="mb-0 text-secondary"><?= htmlspecialchars($c['contenu']) ?></p>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>

            <!-- Boutons navigation stylés et plus petits -->
            <div class="d-flex">
              <button class="carousel-control-prev" type="button" data-bs-target="#commentSlider" data-bs-slide="prev" style="width:40px; height:40px;">
                  <span class="carousel-control-prev-icon" style="background-color: rgba(0,0,0,0.6); border-radius:50%;"></span>
              </button>

              <button class="carousel-control-next" type="button" data-bs-target="#commentSlider" data-bs-slide="next" style="width:40px; height:40px;">
                  <span class="carousel-control-next-icon" style="background-color: rgba(0,0,0,0.6); border-radius:50%;"></span>
              </button>
            </div>

        </div>
    <?php else: ?>
        <p class="text-center text-muted">Aucun commentaire pour cet article.</p>
    <?php endif; ?>
</div>


            <br><br>

        <?php if(isset($article) && $article): ?>
            <div class="container">
                <h2>Posts similaires</h2>
                <br>
                <div class="similars-posts container d-flex gap-2">
                <?php
                  if(isset($similar_articles) && !empty($similar_articles)){
                    foreach($similar_articles as $similar_article){
                      echo '
                        <div class="">
                          <div
                              class="row g-0 border rounded overflow-hidden flex-md-row mb-4 shadow-sm h-md-250 position-relative"
                          >
                              <div class="col p-4 d-flex flex-column position-static">
                              <strong class="d-inline-block mb-2 text-success-emphasis"
                                  >'.htmlspecialchars($similar_article['categorie']).'</strong
                              >
                              <h3 class="mb-0">'.substr(htmlspecialchars($similar_article['titre']), 0, 40).'...'.'</h3>
                              <div class="mb-1 text-body-secondary">'.$similar_article['date_pub'].'</div>
                              <p class="mb-auto">
                                  ' . htmlspecialchars(substr(strip_tags($similar_article['contenu']),0, 90), ENT_QUOTES, 'UTF-8') . '...' . '
                              </p>
                              <a
                                  href="http://localhost/Blog/src/Views/post/single.php?id='.$similar_article['id'].'"
                                  class="icon-link gap-1 icon-link-hover stretched-link"
                              >
                                  Continuer à lire
                                  <svg class="bi" aria-hidden="true">
                                  <use xlink:href="#chevron-right"></use>
                                  </svg>
                              </a>
                              </div>
                              <div class="col-auto d-none d-lg-block">';
                                $thumbnailUrl = !empty($similar_article['thumbnail']) ? 'http://localhost/Blog/' . htmlspecialchars($similar_article['thumbnail'], ENT_QUOTES, 'UTF-8') : '';
                                if (!empty($thumbnailUrl)) {
                                  echo '<img src="' . $thumbnailUrl . '" alt="' . htmlspecialchars($similar_article['titre'], ENT_QUOTES, 'UTF-8') . '" class="bd-placeholder-img" style="width: 200px; height: 250px; object-fit: cover;">';
                                } else {
                                  echo '<svg
                                    aria-label="Placeholder: Thumbnail"
                                    class="bd-placeholder-img"
                                    height="250"
                                    preserveAspectRatio="xMidYMid slice"
                                    role="img"
                                    width="200"
                                    xmlns="http://www.w3.org/2000/svg"
                                  >
                                    <title>Placeholder</title>
                                    <rect width="100%" height="100%" fill="#55595c"></rect>
                                    <text x="50%" y="50%" fill="#eceeef" dy=".3em">Thumbnail</text>
                                  </svg>';
                                }
                                echo '
                              </div>
                          </div>
                        </div>
                      ';
                    }
                  } else {
                    echo '<p>Aucun article similaire disponible.</p>';
                  }
                ?>
                </div>
            </div>
        <?php endif; ?>
        <?php endif; ?>

      <div class="newsleter container p-5" id="newsletter">
        <h4>Abonnez-vous à notre newsleter</h4>
        <form method="POST">
            <div class="input-group mb-3">
                <span class="input-group-text">email</span>
                <input type="text" class="form-control" placeholder="exemple@gmail.com">
                <button type="button" class="btn btn-primary">S'abonner</button>
            </div>
        </form>
      </div>
    </main>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
  </body>
</html>