<?php
require_once 'config/database.php';
$apprenants = $pdo->query('SELECT count(*) from apprenants')->fetchColumn();
$sujets = $pdo->query('SELECT count(*) from sujets')->fetchColumn();
$presentations = $pdo->query('SELECT count(*) from presentations')->fetchColumn();
$note_Moyenne = $pdo->query('SELECT round(avg(note),2) from presentations')->fetchColumn();
$notes_parSujet = $pdo->query('SELECT sujets.titre,round(avg(presentations.note),2) as note_moyene 
from presentations inner join sujets on sujets.id = presentations.sujet_id
group by sujets.id,sujets.titre')->fetchAll();
$top3_aprennats = $pdo->query('SELECT apprenants.nom,
       ROUND(AVG(presentations.note), 2) AS note
        FROM apprenants
        INNER JOIN presentations
        ON apprenants.id = presentations.apprenant_id
        WHERE presentations.note IS NOT NULL
        GROUP BY apprenants.id, apprenants.nom
        ORDER BY note DESC
        LIMIT 3')->fetchAll();
$presentation_par_categorie = $pdo->query('SELECT sujets.categorie,count(presentations.id) as nbr
from sujets left join presentations on sujets.id = presentations.sujet_id
group by sujets.categorie ')->fetchAll();

$sujet_jamais_presenter = $pdo->query('SELECT sujets.titre,sujets.difficulte
from sujets left join presentations
on sujets.id = presentations.sujet_id where presentations.sujet_id is null ')->fetchAll();

$apprenants_sans_presentation = $pdo->query('SELECT apprenants.nom, count(presentations.apprenant_id) as nbr
from apprenants left join presentations
on apprenants.id = presentations.apprenant_id
where presentations.apprenant_id is null
group by apprenants.id,apprenants.nom 
 ')->fetchAll();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Statistiques · VeilleHub</title>
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>
<!-- Barre de navigation -->
<header class="topbar">
    <div class="topbar-inner">
        <a class="brand" href="index.php">Veille<span>Hub</span></a>
        <nav class="nav">
            <a href="index.php">Statistiques</a>
            <a href="sujets/index.php">Sujets</a>
            <a href="apprenants/index.php">Apprenants</a>
            <a href="presentations/index.php">Présentations</a>
        </nav>
    </div>
</header>
<main class="container">
<!-- Titre de la page -->
<div class="page-head">
    <div>
        <h1>Statistiques</h1>
        <p class="subtitle">Le suivi des veilles de la classe en un coup d'œil.</p>
    </div>
</div>

<!-- Chiffres clés -->
<section class="kpis">
    <div class="kpi">
        <div class="kpi-value"><?= $apprenants?></div>
        <div class="kpi-label">Apprenants</div>
    </div>
    <div class="kpi">
        <div class="kpi-value"><?= $sujets ?></div>
        <div class="kpi-label">Sujets de veille</div>
    </div>
    <div class="kpi">
        <div class="kpi-value"><?= $presentations ?></div>
        <div class="kpi-label">Présentations</div>
    </div>
    <div class="kpi">
        <div class="kpi-value"><?= $note_Moyenne ?></div>
        <div class="kpi-label">Note moyenne / 20</div>
    </div>
</section>

<!-- Statistiques détaillées -->
<div class="grid-2">
    <section class="card">
        <h2>Note moyenne par sujet</h2>
        <ul class="list">
            <?php foreach ($notes_parSujet as $note): ?>
            <li><span><?= htmlspecialchars($note['titre']) ?></span>
                <strong><?= htmlspecialchars($note['note_moyene']) ?></strong>
            </li>
            <?php endforeach; ?>
        </ul>
    </section>

    <section class="card">
        <h2>Top 3 des apprenants</h2>
        <ul class="list">
            <?php foreach ($top3_aprennats as $top): ?>
            <li><span><?= htmlspecialchars($top['nom']) ?></span>
            <strong><?= htmlspecialchars($top['note']) ?></strong></li>
            <?php endforeach; ?>
        </ul>
    </section>

    <section class="card">
        <h2>Présentations par catégorie</h2>
        <ul class="list">
            <?php foreach($presentation_par_categorie as $pr): ?>
            <li><span><?= htmlspecialchars($pr['categorie'])?></span>
            <strong><?= htmlspecialchars($pr['nbr'])?></strong></li>
            <?php endforeach; ?>
        </ul>
    </section>

    <section class="card">
        <h2>Sujets jamais présentés</h2>
        <ul class="list">
            <?php foreach($sujet_jamais_presenter as $sujet): ?>
            <li>
                <span><?= htmlspecialchars($sujet['titre'])?></span>
                <span class="badge badge-amber">
                    <?= $sujet['difficulte'] == 1 ? 'Facile' : ($sujet['difficulte'] == 2 ? 'Moyen' : 'Difficile') ?>
                </span>
            </li>
            <?php endforeach;?>
        </ul>
    </section>

    <section class="card">
        <h2>Apprenants sans présentation</h2>
        <ul class="list">
            <?php foreach($apprenants_sans_presentation as $aprenant) : ?>
            <li><span><?= htmlspecialchars($aprenant['nom'])?></span>
            <span class="badge badge-red">
                <?= $aprenant['nbr']?>
                présentation</span></li>
            <?php endforeach; ?>
        </ul>
    </section>
</div>

</main>
<!-- Pied de page -->
<footer class="footer">VeilleHub · gestion des veilles de la classe</footer>
</body>
</html>
