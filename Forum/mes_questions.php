<?php
include 'actions/database.php';
include 'actions/userQuestionsAction.php';

if(!isset($_SESSION['auth'])){
    header('Location: http://localhost/Forum/signin.php');
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<?php include 'includes/head.php'; ?>
<body>
<?php include 'includes/navbar.php'; ?>

<div class="container text-center" style="margin-top:40px">
    <h1 style="margin-bottom: 20px;">Mes Questions</h1>
    <div class="questions d-flex gap-3 flex-wrap justify-content-center">

    <?php if (isset($_SESSION['succes'])): ?>
        <div class="alert alert-success text-center">
            <?= $_SESSION['succes'] ?>
        </div>
        <?php unset($_SESSION['succes']); ?>
    <?php endif; ?>

    <?php if (isset($_SESSION['edit_succes'])): ?>
        <div class="alert alert-success text-center">
            <?= $_SESSION['edit_succes'] ?>
        </div>
        <?php unset($_SESSION['edit_succes']); ?>
    <?php endif; ?>

    <?php if (isset($_SESSION['delete_succes'])): ?>
        <div class="alert alert-success text-center">
            <?= $_SESSION['delete_succes'] ?>
        </div>
        <?php unset($_SESSION['delete_succes']); ?>
    <?php endif; ?>
    
        <?php
        if (isset($errormsg)) {
            echo '<p>' . $errormsg . '</p>';
        } else {
            foreach ($UsersQuestions as $question): ?>
                <div class="card mb-3" style="width: 27rem;">
                    <div class="card-body">
                        <h5 class="card-title"><?= htmlspecialchars($question['title']) ?></h5>
                        <p class="card-text"><?= nl2br(htmlspecialchars($question['description'])) ?></p>
                        <p class="card-text"><?= nl2br(htmlspecialchars($question['content'])) ?></p>
                        <p class="card-text text-muted">
                            Publié par <?= htmlspecialchars($question['auteur']) ?> le <?= htmlspecialchars($question['date']) ?>
                        </p>
                        <div class="buttons d-flex gap-4 justify-content-center align-items-center">
                            <a href="showQuestion.php?id=<?= $question['question_id'] ?>"><i role="button" class="fa-solid fa-eye"></i></a>
                            <a href="modifyQuestion.php?id=<?= $question['question_id'] ?>"><i class="fa-solid fa-pen-to-square"></i></a>
                            <a href="actions/deleteQuestion.php?id=<?= $question['question_id'] ?>"><i role="button" class="fa-solid fa-trash text-danger"></i></a>
                        </div>
                    </div>
                </div>
            <?php endforeach;
        }
        ?>

    </div>
</div>
</body>
</html>
