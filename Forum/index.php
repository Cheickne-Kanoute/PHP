<?php
include 'actions/showQuestionsAction.php';
include 'actions/search.php';
?>

<!DOCTYPE html>
<html lang="fr">
<?php include 'includes/head.php' ?>
<body>
    <?php include 'includes/navbar.php' ?>
    <h1 class="text-center mt-4 mb-4">Bienvenue sur le Forum</h1>

    <form class="d-flex my-3" role="search" method="GET" style="margin-inline: 30px;">
        <input class="form-control me-2" type="search" name="q" placeholder="Recherche..." aria-label="Recherche" required>
        <button class="btn btn-outline-primary" type="submit">Rechercher</button>
    </form>

    <?php
    if (isset($error)) {
        echo '<p style="color:red;text-align:center;">' . htmlspecialchars($error) . '</p>';
    }
    else if (isset($results) && !empty($results)) {
        echo '<h1 style="font-size: 1rem;text-align:center;">Résultats de la recherche pour : "' . htmlspecialchars($query) . '"</h1>';
        echo '<div class="questions d-flex gap-3 flex-wrap justify-content-center">';
        foreach ($results as $question): ?>
            <div class="card mb-3" style="width: 27rem;height: 100%;">
                <div class="card-body">
                    <a href="showQuestion.php?id=<?= $question['question_id'] ?>"><h5 class="card-title"><?= htmlspecialchars($question['title']) ?></h5></a>
                    <p class="card-text"><?= nl2br(htmlspecialchars($question['description'])) ?></p>
                    <p class="card-text" style=""><?= nl2br(htmlspecialchars($question['content'])) ?></p>
                    <p class="card-text text-muted">
                        Publié par <?= htmlspecialchars($question['auteur']) ?> le <?= htmlspecialchars($question['date']) ?>
                    </p>
                </div>
            </div>
        <?php endforeach;
        echo '</div>';
    } else {
        echo '<div class="questions d-flex gap-3 flex-wrap justify-content-center">';
        if (isset($errormsg)) {
            echo '<p>' . $errormsg . '</p>';
        } else {
            foreach ($questions as $question): ?>
                <div class="card mb-3" style="width: 27rem;height: 100%;">
                    <div class="card-body">
                        <a href="showQuestion.php?id=<?= $question['question_id'] ?>"><h5 class="card-title"><?= htmlspecialchars($question['title']) ?></h5></a>
                        <p class="card-text"><?= nl2br(htmlspecialchars($question['description'])) ?></p>
                        <p class="card-text" style=""><?= nl2br(htmlspecialchars($question['content'])) ?></p>
                        <p class="card-text text-muted">
                            Publié par <?= htmlspecialchars($question['auteur']) ?> le <?= htmlspecialchars($question['date']) ?>
                        </p>
                    </div>
                </div>
            <?php endforeach;
        }
        echo '</div>';
    }
    ?>
    <a href="les_questions.php" class="plus" style="display:flex; justify-content:center;padding:10px 15px; text-decoration:none; background: blue; color:white; max-width:150px; border-radius: 5px; margin:10px auto;">Voir Plus</a>
</body>
</html>