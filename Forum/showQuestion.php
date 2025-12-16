<?php
include 'actions/database.php';
include 'actions/publish_commentAction.php';
include 'actions/show_commentAction.php';

if(!isset($_SESSION['auth'])){
    header('Location: http://localhost/Forum/signin.php');
    exit();
}

if(isset($_GET['id']) AND !empty($_GET['id'])){
    $questionId = $_GET['id'];

    $getquestion = $bdd->prepare('SELECT * FROM questions WHERE question_id = ?');
    $getquestion->execute([$questionId]);

    if($getquestion->rowCount() > 0){
        $question = $getquestion->fetch();
    }else{
        $error = "Question introuvable.";
    }
}else{
    $error = "Identifiant invalide.";
}
?>

<!DOCTYPE html>
<html lang="fr">
<?php include 'includes/head.php'; ?>
<body>
    <?php include 'includes/navbar.php' ?>

    <?php if (isset($_SESSION['errorComment'])): ?>
        <div class="alert alert-success text-center">
            <?= $_SESSION['errorComment'] ?>
        </div>
        <?php unset($_SESSION['errorComment']); ?>
    <?php endif; ?>

    <?php if(isset($error)): ?>
        <p><?= $error ?></p>
    <?php else: ?>
        <div class="question" style="padding: 30px;">
            <h1><?= htmlspecialchars($question['title']) ?></h1>
            <p><?= nl2br(htmlspecialchars($question['description'])) ?></p>
            <p><?= nl2br(htmlspecialchars($question['content'])) ?></p>
            <p class="text-muted">Publié par <?= htmlspecialchars($question['auteur']) ?> le <?= htmlspecialchars($question['date']) ?></p>
        </div>
        <form class="comment-box" style="padding: 10px;" method="post" >
            <label for="exampleInputEmail1" class="form-label">Repondez par un commentaire</label>
            <textarea class="form-control" aria-describedby="emailHelp" name="comment-text"></textarea>
            <button type="submit" class="btn btn-primary" style="margin-top:10px;" name="Soumettre">Soumettre</button>
        </form>

        <div class="comments" style="padding: 10px;">
            <p style="font-weight: bold;">Voici les commentaires</p>
        <?php
            if (isset($errorcomm)) {
                echo '<p>' . $errorcomm . '</p>';
            } else {
                foreach ($comments as $comment): ?>
                    <div class="card mb-3" style="height:auto;padding:1%">
                        <p class="comment-text">
                            <?= $comment['commentaire'] ?>
                        </p>
                        <P class="details" style="opacity:0.8;">
                            Publier par <span><?= $comment['publier_par'] ?> </span>
                            Le <span><?= $comment['date'] ?> </span>
                        </P>
                    </div>
                <?php endforeach;
            }
        ?>
        </div>
    <?php endif; ?>

</body>
</html>