<?php
    require_once "../config/database.php";
    $aprenants = $pdo->query("SELECT * from apprenants")->fetchAll();
    $sujets = $pdo->query("SELECT * from sujets")->fetchAll();
    $erreurs = [];
    if($_SERVER["REQUEST_METHOD"] === "POST"){
        $apprenant_id = (int) $_POST["apprenant_id"] ?? 0;
        $sujet_id = (int) $_POST["sujet_id"] ?? 0;
        $date_presentation = $_POST["date_presentation"] ?? "";

        if($apprenant_id === 0) $erreurs [] = "le Champs Aprenant est Obligatoire";
        if($sujet_id === 0) $erreurs [] = "le Champs sujet est Obligatoire";
        if($date_presentation === "") $erreurs [] = "le Champs date est Obligatoire";

        $presentation_id = $pdo->prepare("SELECT id from presentations where apprenant_id = :apprenant_id and sujet_id = :sujet_id");
        $presentation_id->execute(["apprenant_id"=>$apprenant_id,"sujet_id"=>$sujet_id]);
        if($presentation_id->rowCount() > 0) $erreurs [] = "la presentation a ete deja reserve";

        if(empty($erreurs)){
            $insertInto = $pdo->prepare("INSERT INTO presentations(apprenant_id,sujet_id,date_presentation)
            values(:apprenant_id,:sujet_id,:date_presentation)");
            $stmt = $insertInto->execute(["apprenant_id" => $apprenant_id , "sujet_id" => $sujet_id , "date_presentation" => $date_presentation]);
            var_dump($stmt);
            if($stmt){
                header('Location: index.php?succes=12');
                exit;
            }
            else{
                header('Location: index.php?info=12');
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
    <title>Planifier une présentation · VeilleHub</title>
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
        <h1>Planifier une présentation</h1>
        <p class="subtitle">Choisir un apprenant, un sujet et une date.</p>
    </div>
    <a class="btn btn-light" href="../presentations/index.php">← Retour à la liste</a>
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
<?php endif;?>


<!-- Formulaire -->
<section class="card">
    <form class="form" method="post" action="create.php" novalidate>
        <div class="form-row">
            <div>
                <label for="apprenant_id">Apprenant</label>
                <select id="apprenant_id" name="apprenant_id">
                    <option value="">— Choisir un apprenant —</option>
                    <?php foreach($aprenants as $aprent):?>
                    <option value="<?= $aprent["id"] ?>"><?= $aprent["nom"] ." ". $aprent["prenom"] ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div>
                <label for="sujet_id">Sujet</label>
                <select id="sujet_id" name="sujet_id">
                    <option value="">— Choisir un sujet —</option>
                    <?php foreach($sujets as $sujet):?>
                    <option value="<?= $sujet["id"] ?>"><?= $sujet["titre"]?></option>
                    <?php endforeach; ?>
                </select>
            </div>
        </div>

        <div>
            <label for="date_presentation">Date de la présentation</label>
            <input type="date" id="date_presentation" name="date_presentation" value="">
        </div>

        <div class="form-actions">
            <button class="btn" type="submit">Planifier</button>
            <a class="btn btn-light" href="../presentations/index.php">Annuler</a>
        </div>
    </form>
</section>

</main>
<!-- Pied de page -->
<footer class="footer">VeilleHub · gestion des veilles de la classe</footer>
</body>
</html>
