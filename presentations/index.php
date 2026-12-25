<?php
require_once '../config/database.php';
$presentations = $pdo->query("SELECT presentations.*, apprenants.nom, sujets.titre
from presentations inner join apprenants on apprenants.id = presentations.apprenant_id
inner join sujets on sujets.id = presentations.sujet_id
ORDER BY presentations.date_presentation DESC
")->fetchAll();

    try{
        if($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["id"])){
        $id = (int) $_POST["id"];
        $isValid = $pdo->prepare("DELETE from presentations where id = :id");
        $isValid->execute(["id" => $id]);
        if($isValid->rowCount() > 0){
            header("Location: index.php?succes=30");
            exit;
        }
        else{
            header("Location: index.php?error=31");
            exit;
        }
    }
    }
    catch (PDOException $e) {
        if (($e->errorInfo[1] ?? null) == 1451) {
            header('Location: index.php?error=30');
        } else {
            header('Location: index.php?error=30');
        }
        exit;
    }
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Présentations · VeilleHub</title>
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
        <h1>Présentations</h1>
        <p class="subtitle">Qui présente quelle veille, quand, et avec quelle note.</p>
    </div>
    <a class="btn" href="../presentations/create.php">+ Planifier une présentation</a>
</div>

<?php if(isset($_GET["error"]) && $_GET["error"] === "31"): ?>
    <div class="alert alert-error">Aucune Presentation Supprime .</div>
<?php elseif(isset($_GET["error"]) && $_GET["error"] === "30"): ?>
    <div class="alert alert-error">Tu peux pas supprimer la Presentation .</div>
<?php elseif(isset($_GET["succes"]) && $_GET["succes"] === "30"): ?>
<!-- Message de succès -->
    <div class="alert alert-success">La présentation a été Bien Supprime.</div>
<?php endif; ?>

<?php if(isset($_GET["succes"]) && $_GET["succes"] === "40"): ?>
    <div class="alert alert-success">La présentation a été Bien Modifier.</div>
<?php endif; ?>
<?php if(isset($_GET["info"]) && $_GET["info"] === "no_change"): ?>
    <div class="alert alert-error">Aucune Presentation Modifer .</div>
<?php endif; ?>

<?php if(isset($_GET['succes']) && $_GET['succes'] === "12"): ?>
    <div class="alert alert-success">La présentation a été Bien Ajoiter.</div>
<?php elseif(isset($_GET['info']) && $_GET['info'] === "12"): ?>
    <div class="alert alert-error">Aucune Presentation Ajouter .</div>
<?php endif;?>

<!-- Tableau des présentations -->
<section class="card table-wrap">
    <table>
        <thead>
            <tr>
                <th>Date</th>
                <th>Apprenant</th>
                <th>Sujet</th>
                <th>Note</th>
                <th>Feedback</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach($presentations as $presentation): ?>
            <tr>
                <td><?= htmlspecialchars($presentation["date_presentation"]) ?></td>
                <td><?=htmlspecialchars($presentation["nom"])?></td>
                <td><?= htmlspecialchars($presentation["titre"]) ?></td>
                <td><span class="badge badge-green"><?= ($presentation["note"]) ?? 0 ?> /20 </span></td>
                <td><?= ($presentation["feedback"]) ?? "Aucune Feedback" ?></td>
                <td class="actions">
                    <a class="btn btn-light btn-sm" href="../presentations/edit.php?id=<?= $presentation["id"] ?>">Noter</a>
                    <form method="post" action="index.php">
                        <input type="hidden" name="id" value="<?= $presentation["id"] ?>">
                        <button class="btn btn-danger btn-sm" type="submit">Supprimer</button>
                    </form>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</section>

</main>
<!-- Pied de page -->
<footer class="footer">VeilleHub · gestion des veilles de la classe</footer>
</body>
</html>
