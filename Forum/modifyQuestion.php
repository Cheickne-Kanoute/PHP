<?php
session_start();

if(!isset($_SESSION['auth'])){
    header('Location: http://localhost/Forum/signin.php');
    exit();
}

include 'actions/database.php';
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
if(isset($_POST['validate'])){
    $new_title = htmlspecialchars(string: $_POST['title']);
    $new_description = htmlspecialchars($_POST['description']);
    $new_content = htmlspecialchars($_POST['content']);

    if(!empty($new_title) AND !empty($new_description) AND !empty($new_content)){
        $update = $bdd->prepare( 'UPDATE questions SET title = ?, description = ?, content = ? WHERE question_id = ?');
        $update->execute(array(
            $new_title,
            $new_description,
            $new_content,
            $question['question_id']
        ));
        $_SESSION['edit_succes'] = "Question modifiée !";
        header('Location: mes_questions.php');
        exit();
    }else{
        $error = "Veillez remplir tous les champs";
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<?php include 'includes/head.php'; ?>
<body>
    <?php include 'includes/navbar.php' ?>
    <h1 class="text-center mt-4">Modification</h1>

    <?php if(isset($error)) : ?>
       <?php echo'<p>' . $error . '</p>' ?>
       <?php unset($error) ?>
    <?php else: ?>
            <form class="contenair" method="POST" style="padding: 50px 20px; max-width: 500px; margin: auto;">
                <div class="mb-3">
                    <label for="exampleInputEmail1" class="form-label">Titre de la question</label>
                    <input type="text" class="form-control" aria-describedby="emailHelp" name="title" value="<?= htmlspecialchars($question['title']) ?>">
                </div>
                <div class="mb-3">
                    <label for="exampleInputEmail1" class="form-label">Description de la question</label>
                    <textarea class="form-control" aria-describedby="emailHelp" name="description" ><?= htmlspecialchars($question['description']) ?></textarea>
                </div>
                <div class="mb-3">
                    <label for="exampleInputEmail1" class="form-label">Contenu de la question</label>
                    <textarea class="form-control" aria-describedby="emailHelp" name="content"><?= htmlspecialchars($question['content']) ?></textarea>
                </div>
                <button type="submit" class="btn btn-primary" name="validate">Publier la question</button>
            </form>
    <?php endif ?>
</body>
</html>