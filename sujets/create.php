<?php
    require_once '../config/database.php';
    $erreurs=[];
    $formateurs = $pdo->query("SELECT * from formateurs")->fetchAll();
    if ($_SERVER["REQUEST_METHOD"] === "POST"){
        $titre = trim($_POST['titre'] ?? '');
        $categorie = $_POST['categorie'] ?? '';
        $difficulte = (int) $_POST['difficulte'] ?? 0 ;
        $description = trim($_POST['description'] ?? '');
        // $formateur_id = (int) $_POST['formateur_id'] ?? 0 ;
        $formateur_id = filter_var($_POST['formateur_id'] ?? 0, FILTER_VALIDATE_INT);
        if($titre === '') $erreurs[] = 'le titre est Obligatoire';
        if($categorie ==='') $erreurs[] = 'la Categorie est Obligatoire';
        if(!in_array($categorie,['front', 'back', 'bdd', 'outils', 'soft_skills'])) $erreurs[] = 'doit choisir une categorie precise';
        if($difficulte === 0) $erreurs[] = 'la difficulte est Obligatoire';
        if(!in_array($difficulte,[1,2,3])) $erreurs[] = 'la difficulte doit etre entre 1 et 3';
        if($formateur_id === 0) $erreurs[] = 'le formateur est Obligatoire';

        if(empty($erreurs)){
            $sujet = $pdo->query("INSERT INTO sujets (titre,categorie,difficulte,description,formateur_id)
            value('$titre','$categorie',$difficulte,'$description',$formateur_id)");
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
    <title>Ajouter un sujet · VeilleHub</title>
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
        <h1>Ajouter un sujet</h1>
        <p class="subtitle">Un nouveau sujet de veille pour la classe.</p>
    </div>
    <a class="btn btn-light" href="../sujets/index.php">← Retour à la liste</a>
</div>

<?php if(!empty($erreurs)): ?>
        <div class="alert alert-error">
            Merci de corriger les erreurs suivantes :
            <ul>
                <?php foreach($erreurs as $err): ?>
                <li><?= $err?></li>
                <?php endforeach; ?>
            </ul>
        </div>
<?php endif; ?>



<!-- Formulaire -->
<section class="card">
    <form class="form" method="post" action="create.php" novalidate>
        <div>
            <label for="titre">Titre</label>
            <input type="text" id="titre" name="titre" value="<?= htmlspecialchars($titre ?? '') ?>" placeholder="Ex. Docker pour les débutants">
        </div>

        <div class="form-row">
            <div>
                <label for="categorie">Catégorie</label>
                <select id="categorie" name="categorie">
                    <option value="">— Choisir —</option>
                    <option value="front">Frontend</option>
                    <option value="back">Backend</option>
                    <option value="bdd">Base de données</option>
                    <option value="outils">Outils</option>
                    <option value="soft_skills">Soft skills</option>
                </select>
            </div>
            <div>
                <label for="difficulte">Difficulté</label>
                <select id="difficulte" name="difficulte">
                    <option value="">— Choisir —</option>
                    <option value="1">1 · Facile</option>
                    <option value="2">2 · Moyen</option>
                    <option value="3">3 · Difficile</option>
                </select>
            </div>
        </div>

        <div>
            <label for="formateur_id">Proposé par</label>
            <select id="formateur_id" name="formateur_id">
                <option value="">— Choisir un formateur —</option>
                <?php foreach($formateurs as $formateur): ?>
                <option value="<?= $formateur['id'] ?>"><?= $formateur['nom'] ?></option>
                <?php endforeach; ?>
            </select>
        </div>

        <div>
            <label for="description">Description <span class="hint">(facultatif)</span></label>
            <textarea id="description" name="description" placeholder="Ce que la veille doit couvrir…"></textarea>
        </div>

        <div class="form-actions">
            <button class="btn" type="submit">Enregistrer</button>
            <a class="btn btn-light" href="../sujets/index.php">Annuler</a>
        </div>
    </form>
</section>

</main>
<!-- Pied de page -->
<footer class="footer">VeilleHub · gestion des veilles de la classe</footer>
</body>
</html>
