<?php 
require_once '../config/database.php';
$erreurs=[];
if ($_SERVER["REQUEST_METHOD"] === "POST"){
    $nom = trim($_POST["nom"] ?? '');
    $prenom = trim($_POST["prenom"] ?? '');
    $email = trim($_POST["email"] ?? '');
    $classe = trim($_POST["classe"] ?? '');
    $checkEmail = $pdo->prepare('SELECT email from apprenants where email = :email');
    $checkEmail->execute(["email"=> $email]);
    if($checkEmail->rowCount() > 0) $erreurs[] = "L'email est deja definit";
    if($nom === '' ) $erreurs[] = "Le nom est Obligatoire";
    if($prenom === '' ) $erreurs[] = "Le Prenom est Obligatoire";
    if($email === '') $erreurs[] = "L'email est Obligatoire";
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $erreurs[] = "Le format de l'email est invalide.";
    if(empty($erreurs)){
        $toInsert = $pdo->prepare("INSERT into apprenants(nom,prenom,email,classe)
        values(:nom ,:prenom ,:email ,:classe)");
        $aprenant = $toInsert->execute(["nom"=>$nom,"prenom"=>$prenom,"email"=>$email,"classe"=>$classe]);
        if($aprenant){
            header('Location: index.php?succes=20');
            exit;
        }
        else{
            header('Location: index.php?error=20');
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
    <title>Ajouter un apprenant · VeilleHub</title>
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
        <h1>Ajouter un apprenant</h1>
        <p class="subtitle">Inscrire un apprenant dans VeilleHub.</p>
    </div>
    <a class="btn btn-light" href="../apprenants/index.php">← Retour à la liste</a>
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
    <form class="form" method="post" action="create.php" novalidate>
        <div class="form-row">
            <div>
                <label for="nom">Nom</label>
                <input type="text" id="nom" name="nom" value="<?= ($nom) ?? "" ?>">
            </div>
            <div>
                <label for="prenom">Prénom</label>
                <input type="text" id="prenom" name="prenom" value="<?= ($prenom) ?? "" ?>">
            </div>
        </div>

        <div>
            <label for="email">Email</label>
            <input type="email" id="email" name="email" value="<?= ($email) ?? "" ?>" placeholder="prenom.nom@example.com">
        </div>

        <div>
            <label for="classe">Classe <span class="hint">(A1 par défaut)</span></label>
            <input type="text" id="classe" name="classe" value="<?= ($classe) ?? "A1" ?>">
        </div>

        <div class="form-actions">
            <button class="btn" type="submit">Enregistrer</button>
            <a class="btn btn-light" href="../apprenants/index.php">Annuler</a>
        </div>
    </form>
</section>

</main>
<!-- Pied de page -->
<footer class="footer">VeilleHub · gestion des veilles de la classe</footer>
</body>
</html>
