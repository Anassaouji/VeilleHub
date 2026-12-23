<?php
    require_once '../config/database.php';
    $erreurs=[];
    if ($_SERVER['REQUEST_METHOD'] === 'GET' && !isset($_GET['id'])) {
        header('Location: index.php');
        exit;
    }
    if($_SERVER["REQUEST_METHOD"] === "GET" && isset($_GET['id'])){
        $id = (int) $_GET['id'] ?? $_POST['id'] ?? 0;
        $sujet = $pdo->query("SELECT * FROM sujets WHERE id = $id")->fetch();
        $formateurs = $pdo->query("SELECT id, nom FROM formateurs")->fetchAll();

        if (!$sujet) {
        header("Location: index.php");
        exit;
}
    }
    if(isset($_POST['id'])){
        $id = $_POST['id'];
        $titre = trim($_POST['titre'] ?? '');
        $categorie = $_POST['categorie'] ?? '';
        $difficulte = (int) $_POST['difficulte'] ?? 0 ;
        $description = trim($_POST['description'] ?? '');
        $formateur_id = (int) $_POST['formateur_id'] ?? 0 ;
        if($titre === '') $erreurs[] = 'le titre est Obligatoire';
        if($categorie ==='') $erreurs[] = 'la Categorie est Obligatoire';
        if($difficulte === 0) $erreurs[] = 'la difficulte est Obligatoire';
        if($formateur_id === 0) $erreurs[] = 'le formateur est Obligatoire';

        // Conserver les valeurs saisies
        
        $sujet['id'] = $id;
        $sujet['titre'] = $titre;
        $sujet['categorie'] = $categorie;
        $sujet['difficulte'] = $difficulte;
        $sujet['description'] = $description;
        $sujet['formateur_id'] = $formateur_id;
        $formateurs = $pdo->query("SELECT id, nom FROM formateurs")->fetchAll();

        if(empty($erreurs)){
            $sujet = $pdo->query("UPDATE sujets 
            set titre = '$titre', categorie = '$categorie' , difficulte = '$difficulte' , description = '$description' , 
            formateur_id = $formateur_id where id = $id ");
            header("Location: index.php");
            exit;
        }

    }
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Modifier un sujet · VeilleHub</title>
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
        <h1>Modifier un sujet</h1>
        <p class="subtitle">Mettre à jour les informations du sujet.</p>
    </div>
    <a class="btn btn-light" href="../sujets/index.php">← Retour à la liste</a>
</div>
<?php if(!empty($erreurs)): ?>
<!-- Message d'erreur -->
<div class="alert alert-error">
    Merci de corriger les erreurs suivantes :
    <ul>
        <?php foreach($erreurs as $e): ?>
        <li><?= $e ?></li>
        <?php endforeach; ?>
    </ul>
</div>
<?php endif; ?>

<!-- Formulaire -->
<section class="card">
    <form class="form" method="post" action="edit.php" novalidate>
        <input type="hidden" name="id" value="<?= $sujet['id'] ?>">
        <div>
            <label for="titre">Titre</label>
            <input type="text" id="titre" name="titre" value="<?= htmlspecialchars($sujet['titre']) ?>">
        </div>

        <div class="form-row">
            <div>
                <label for="categorie">Catégorie</label>
                <select id="categorie" name="categorie">
                    <option value="front" <?= htmlspecialchars($sujet['categorie']) === 'front' ? 'selected' : '' ?> >Frontend</option>
                    <option value="back" <?= htmlspecialchars($sujet['categorie']) === 'back' ? 'selected' : '' ?> >Backend</option>
                    <option value="bdd" <?= htmlspecialchars($sujet['categorie']) === 'bdd' ? 'selected' : '' ?> >Base de données</option>
                    <option value="outils" <?= htmlspecialchars($sujet['categorie']) === 'outils' ? 'selected' : '' ?> >Outils</option>
                    <option value="soft_skills" <?= htmlspecialchars($sujet['categorie']) === 'soft_skills' ? 'selected' : '' ?> >Soft skills</option>
                </select>
            </div>
            <div>
                <label for="difficulte">Difficulté</label>
                <select id="difficulte" name="difficulte">
                    <option value="1" <?= $sujet['difficulte'] === 1 ? 'selected' : '' ?>>1 · Facile</option>
                    <option value="2" <?= $sujet['difficulte'] === 2 ? 'selected' : '' ?> >2 · Moyen</option>
                    <option value="3" <?= $sujet['difficulte'] === 3 ? 'selected' : '' ?> >3 · Difficile</option>
                </select>
            </div>
        </div>

        <div>
            <label for="formateur_id">Proposé par</label>
            <select id="formateur_id" name="formateur_id">
                <?php foreach($formateurs as $formateur) : ?>
                <option value="<?= $formateur['id'] ?>" 
                    <?= $sujet['formateur_id'] === $formateur['id'] ? 'selected' : '' ?>>
                    <?= htmlspecialchars($formateur['nom']) ?>
                </option>
                <?php endforeach; ?>
            </select>
        </div>

        <div>
            <label for="description">Description <span class="hint">(facultatif)</span></label>
            <textarea id="description" name="description"><?= htmlspecialchars($sujet["description"] ?? '') ?></textarea>
        </div>

        <div class="form-actions">
            <button class="btn" type="submit">Enregistrer les modifications</button>
            <a class="btn btn-light" href="../sujets/index.php">Annuler</a>
        </div>
    </form>
</section>

</main>
<!-- Pied de page -->
<footer class="footer">VeilleHub · gestion des veilles de la classe</footer>
</body>
</html>
