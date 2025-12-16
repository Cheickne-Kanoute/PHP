<?php
include 'actions/show_all_questionsAction.php';
if(!isset($_SESSION['auth'])){
    header('Location: http://localhost/Forum/signin.php');
    exit();
}
?>

<!DOCTYPE html>
<html lang="fr">
<?php include 'includes/head.php' ?>
<body>
    <?php include 'includes/navbar.php' ?>
    <h1 class="text-center mt-4 mb-4">Decouvrez toutes les questions du Forum</h1>

    <div class="questions d-flex gap-3 flex-wrap justify-content-center">
    <?php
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
    ?>
    </div>
</body>
</html>