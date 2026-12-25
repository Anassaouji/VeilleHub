<?php
    require_once '../config/database.php';
    $errors = [];
    if ($_SERVER['REQUEST_METHOD'] === 'GET' && !isset($_GET['id'])) {
        header('Location: index.php');
        exit;
    }
    if($_SERVER["REQUEST_METHOD"] === "GET" && isset($_GET["id"])){
        $id = (int) $_GET["id"];
        $stmt = $pdo->prepare("SELECT presentations.*, apprenants.nom,
       apprenants.prenom, sujets.titre
        FROM presentations
        INNER JOIN apprenants
        ON apprenants.id = presentations.apprenant_id
        INNER JOIN sujets
        ON sujets.id = presentations.sujet_id
        WHERE presentations.id = :id");
        $stmt->execute(["id"=> $id]);
        $presentation =$stmt->fetch();
    }
    if($_SERVER['REQUEST_METHOD'] === "POST" && isset($_POST["id"])){
        $id = (int) $_POST["id"];
        $note = $_POST["note"] ?? 0;
        $feedback = $_POST["feedback"] ?? "";

        $presentation["id"] = $id;
        $presentation["note"] = $note;
        $presentation["feedback"] = $feedback;
        if($note < 0 || $note > 20){
            $errors[] = "La note doit être un nombre entre 0 et 20.";
        }

        if(empty($errors)){
            $editAprnt = $pdo->prepare("UPDATE presentations set note = :note , feedback = :feedback where id = :id");
            $editAprnt->execute(["note" =>$note,"feedback" => $feedback,"id" => $id]);
            if($editAprnt->rowCount() > 0){
                header("Location: index.php?succes=40");
                exit;
            }
            else{
                header("Location: index.php?info=no_change");
                exit;
            }
        }

    }
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Noter une présentation · VeilleHub</title>
    <link rel="stylesheet" href="../assets/style.css">
</head>
<body>
<!-- Barre de navigation -->
<header class="topbar">
    <div class="topbar-inner">
        <a class="brand" href="../index.php">Veille<span>Hub</span></a>
        <nav class="nav">
            <a href="../index.php">Statistiques</a>
            <a href="../sujets/index.php">Sujets</a>
            <a href="../apprenants/index.php">Apprenants</a>
            <a href="../presentations/index.php">Présentations</a>
        </nav>
    </div>
</header>
<main class="container">
<!-- Titre de la page -->
<div class="page-head">
    <div>
        <h1>Noter une présentation</h1>
        <p class="subtitle">Saisir la note sur 20 et un feedback pour l'apprenant.</p>
    </div>
    <a class="btn btn-light" href="../presentations/index.php">← Retour à la liste</a>
</div>

<?php if(!empty($errors)): ?>
<!-- Message d'erreur -->
<div class="alert alert-error">
    Merci de corriger les erreurs suivantes :
    <ul>
        <?php foreach($errors as $e): ?>
        <li><?= $e ?></li>
        <?php endforeach; ?>
    </ul>
</div>
<?php endif; ?>

<!-- Formulaire -->
<section class="card">
    <form class="form" method="post" action="edit.php" novalidate>
        <input type="hidden" name="id" value="<?= $presentation["id"] ?>">

        <div class="form-row">
            <div>
                <label>Apprenant</label>
                <div class="readonly"><?= $presentation["nom"] . " " . $presentation["prenom"]?></div>
            </div>
            <div>
                <label>Sujet</label>
                <div class="readonly"><?= $presentation["titre"]?></div>
            </div>
        </div>

        <div>
            <label>Date</label>
            <div class="readonly"><?= $presentation["date_presentation"] ?></div>
        </div>

        <div>
            <label for="note">Note <span class="hint">(sur 20)</span></label>
            <input type="number" id="note" name="note" value="<?= $presentation["note"] ?>" min="0" max="20" step="0.5" placeholder="Ex. 15.5">
        </div>

        <div>
            <label for="feedback">Feedback</label>
            <textarea id="feedback" name="feedback" placeholder="Points forts, points à améliorer…">
                <?= ($presentation["feedback"]) ?? "" ?>
            </textarea>
        </div>

        <div class="form-actions">
            <button class="btn" type="submit">Enregistrer la note</button>
            <a class="btn btn-light" href="../presentations/index.php">Annuler</a>
        </div>
    </form>
</section>

</main>
<!-- Pied de page -->
<footer class="footer">VeilleHub · gestion des veilles de la classe</footer>
</body>
</html>
