<?php 
require_once '../config/database.php';
$errors =[];
if ($_SERVER['REQUEST_METHOD'] === 'GET' && !isset($_GET['id'])) {
        header('Location: index.php');
        exit;
    }
if($_SERVER["REQUEST_METHOD"] === "GET" && isset($_GET["id"])){
    $id =(int) $_GET["id"];
    $findAprenant = $pdo->prepare('SELECT * from apprenants where id = :id');
    $findAprenant->execute(["id" => $id]);
    $aprenant = $findAprenant->fetch();
}
if($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["id"])){
    $id = (int) $_POST["id"];
    $nom = trim($_POST["nom"] ?? '');
    $prenom = trim($_POST["prenom"] ?? '');
    $email = trim($_POST["email"] ?? '');
    $classe = trim($_POST["classe"] ?? '');

    $aprenant['id'] = $id;
    $aprenant['nom'] = $nom;
    $aprenant['prenom'] = $prenom;
    $aprenant['email'] = $email;
    $aprenant['classe'] = $classe;
    
    $checkEmail = $pdo->prepare("SELECT id FROM apprenants WHERE email = :email AND id != :id");
    $checkEmail->execute(["email" => $email,"id" =>$id]);
    if($email === ''){
        $errors[] = "tu doit remplir le champs Email ";
    }
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = "Le format de l'email est invalide.";
    if($checkEmail->rowCount() > 0 ){
        $errors[] = "Email deja definit l'email doit etre unique ";
    }
    if($nom ===''){
        $errors[] = "tu doit remplir le champs nom ";
    }
    if($prenom ===''){
        $errors[] = "tu doit remplir le champs prenom ";
    }
    if(empty($errors)){
        $updateAprenant = $pdo->prepare("UPDATE apprenants set
        nom=:nom, prenom= :prenom, email = :email, classe = :classe where id = :id");
        $updateAprenant->execute(["nom" => $nom , "prenom" => $prenom, "email" => $email , "classe"=> $classe,"id" =>$id]);
        if($updateAprenant->rowCount() >0){
            header('Location:index.php?success=10');
            exit;
        }
        else{
            header('Location: index.php?error=10');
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
    <title>Modifier un apprenant · VeilleHub</title>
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
        <h1>Modifier un apprenant</h1>
        <p class="subtitle">Mettre à jour les informations de l'apprenant.</p>
    </div>
    <a class="btn btn-light" href="../apprenants/index.php">← Retour à la liste</a>
</div>

<?php if(!empty($errors)): ?>
    <div class="alert alert-error">
            Merci de corriger les erreurs suivantes :
            <ul>
                <?php foreach($errors as $err): ?>
                <li><?= $err?></li>
                <?php endforeach; ?>
            </ul>
        </div>
<?php endif; ?>

<!-- Formulaire -->
<section class="card">
    <form class="form" method="post" action="edit.php" novalidate>
        <input type="hidden" name="id" value="<?= $aprenant["id"] ?>">

        <div class="form-row">
            <div>
                <label for="nom">Nom</label>
                <input type="text" id="nom" name="nom" value="<?= htmlspecialchars($aprenant["nom"]) ?>">
            </div>
            <div>
                <label for="prenom">Prénom</label>
                <input type="text" id="prenom" name="prenom" value="<?= htmlspecialchars($aprenant["prenom"]) ?>">
            </div>
        </div>

        <div>
            <label for="email">Email</label>
            <input type="email" id="email" name="email" value="<?= htmlspecialchars($aprenant["email"]) ?>">
        </div>

        <div>
            <label for="classe">Classe</label>
            <input type="text" id="classe" name="classe" value="<?= htmlspecialchars($aprenant["classe"]) ?? "A1" ?>">
        </div>

        <div class="form-actions">
            <button class="btn" type="submit">Enregistrer les modifications</button>
            <a class="btn btn-light" href="../apprenants/index.php">Annuler</a>
        </div>
    </form>
</section>

</main>
<!-- Pied de page -->
<footer class="footer">VeilleHub · gestion des veilles de la classe</footer>
</body>
</html>
