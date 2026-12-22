<?php
require_once 'config/database.php';
$formateurs = $pdo->query('SELECT sujets.titre,formateurs.nom FROM formateurs
inner join sujets on formateurs.id = sujets.formateur_id')->fetchAll();
?>
<table border="1">
    <tr><th>Nom Sujet</th><th>Nom Formateur</th></tr>
    <?php foreach ($formateurs as $formateur): ?>
        <tr>
            <td><?= htmlspecialchars($formateur['titre']) ?></td>
            <td><?= htmlspecialchars($formateur['nom']) ?></td>
        </tr>
    <?php endforeach; ?>
</table>

