<?php
    require_once '../config/database.php';
    $apprenants = $pdo->query('SELECT * from apprenants')->fetchAll();

    try{
        if($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['id'])){
        $id = (int) $_POST['id'];
        $delete_aprenant = $pdo->prepare("DELETE FROM apprenants where id = :id");
        $stmt = $delete_aprenant->execute(["id" => $id]);
        $deleted_rows = $delete_aprenant->rowCount();
        if ($deleted_rows > 0) {
            header('Location: index.php?success=1');
            exit;
        } else {
            header('Location: index.php?error=1');
            exit;
        }
    }
    }
    catch(PDOException $e){
        header('Location: index.php?error=1');
        exit;
    }
 ?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Apprenants · VeilleHub</title>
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
        <h1>Apprenants</h1>
        <p class="subtitle">Les apprenants de la classe.</p>
    </div>
    <a class="btn" href="../apprenants/create.php">+ Ajouter un apprenant</a>
</div>

<!-- ajout -->
<?php if(isset($_GET["succes"]) && $_GET["succes"] === "20"):?>
    <div class="alert alert-success">L'apprenant a été bien Ajouter.</div>
<?php endif; ?>
<?php if(isset($_GET["error"]) && $_GET["error"] === "20"):?>
    <div class="alert alert-error">Aucune Apprenant Ajouter.</div>
<?php endif; ?>

<!-- modification -->
<?php if(isset($_GET['success']) && $_GET['success'] === '10'): ?>
    <!-- Message de succès de modfication -->
    <div class="alert alert-success">L'apprenant a été bien Modifier.</div>
<?php endif; ?>
<?php if(isset($_GET['error']) && $_GET['error'] === '10'): ?>
    <!-- Message de succès de modfication -->
    <div class="alert alert-error">Aucune apprenant a été Modifier.</div>
<?php endif; ?>

<?php if(isset($_GET['success']) && $_GET['success'] === '1'): ?>
    <!-- Message de succès -->
    <div class="alert alert-success">L'apprenant a  été bien Supprimer.</div>
<?php elseif(isset($_GET['error']) && $_GET['error'] === '1'): ?>
    <!-- Message de succès -->
    <div class="alert alert-error">Aucune apprenant a été Supprimer.</div>
<?php endif;?>

<!-- Tableau des apprenants -->
<section class="card table-wrap">
    <table>
        <thead>
            <tr>
                <th>Nom</th>
                <th>Prénom</th>
                <th>Email</th>
                <th>Classe</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach($apprenants as $aprenant): ?>
            <tr>
                <td><?= htmlspecialchars($aprenant["nom"]) ?></td>
                <td><?= htmlspecialchars($aprenant["prenom"]) ?></td>
                <td><?= htmlspecialchars($aprenant["email"]) ?></td>
                <td><span class="badge"><?= htmlspecialchars($aprenant["classe"]) ?></span></td>
                <td class="actions">
                    <a class="btn btn-light btn-sm" href="../apprenants/edit.php?id=<?= $aprenant["id"] ?>">Modifier</a>
                    <form method="post" action="index.php">
                        <input type="hidden" name="id" value="<?= $aprenant["id"] ?>">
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
