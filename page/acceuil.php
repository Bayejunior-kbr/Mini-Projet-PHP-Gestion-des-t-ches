<?php
$fichier = "data/taches.json";
if (file_exists($fichier)) {
    $contenu = file_get_contents($fichier);
    $taches = json_decode($contenu, true);
    
} else {
    $taches = [];
}
$statutFiltre = $_GET['statut'] ?? '';
$retardFiltre = isset($_GET['retard']) && $_GET['retard'] === '1';
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Liste des tâches</title>
    <link rel="stylesheet" href="../public/css/style.css">
    <style>
       
        .à\ faire td { background-color: #ffe8e8; text-align: center; }
        .en\ cours td { background-color: #fff4b2; text-align: center; }
        .terminée td { background-color: #c8f7c5; text-align: center; }
        .retard td { border-left: 5px solid red; }
        form { margin-bottom: 20px; }
        label { margin-right: 10px; }
        select { margin-right: 20px; }
    </style>
</head>
<body>

<h1>Liste des tâches</h1>
<form method="get">
    <label>Filtrer par statut :</label>
    <select name="statut">
        <option value="">-- Tous --</option>
        <option value="à faire" <?= $statutFiltre === 'à faire' ? 'selected' : '' ?>>À faire</option>
        <option value="en cours" <?= $statutFiltre === 'en cours' ? 'selected' : '' ?>>En cours</option>
        <option value="terminée" <?= $statutFiltre === 'terminée' ? 'selected' : '' ?>>Terminée</option>
    </select>

    <label>Filtrer les tâches en retard :</label>
    <select name="retard">
        <option value="">-- Tous --</option>
        <option value="1" <?= $retardFiltre ? 'selected' : '' ?>>En retard seulement</option>
    </select>
    <button type="submit">Filtrer</button>
</form>



<?php if (empty($taches)) : ?>
    <p>Aucune tâche enregistrée.</p>
<?php else : ?>
<table border="1" cellpadding="10">
    <thead>
        <tr>
            <th>Titre</th>
            <th>Priorité</th>
            <th>Statut</th>
            <th>Date limite</th>
            <th>Responsable</th>
            <th>Actions</th>
        </tr>
    </thead>
    <tbody>

   <?php foreach ($taches as $tache) :
    $retard = (
        isset($tache['statut'], $tache['date_limite']) &&
        $tache['statut'] != 'terminée' &&
        $tache['date_limite'] < date('Y-m-d')
    );
    if ($statutFiltre !== '' && $tache['statut'] !== $statutFiltre) continue;
    if ($retardFiltre && !$retard) continue;
?>

        <tr class="<?= $tache['statut']; ?> <?= $retard ? 'retard' : '' ?>">
            <td><?= htmlspecialchars($tache['titre']); ?></td>
            <td><?= ucfirst($tache['priorite']); ?></td>
            <td>
                <?php
                switch ($tache['statut']) {
                    case 'à faire': echo 'À faire ⏳'; break;
                    case 'en cours': echo 'En cours 🔄'; break;
                    case 'terminée': echo 'Terminée ✅'; break;
                }
                ?>
            </td>
            <td><?= $tache['date_limite']; ?></td>
            <td><?= htmlspecialchars($tache['responsable']); ?></td>

            <td>
                <a href="traitement/changer_statut.php?id=<?= $tache['id']; ?>">Changer statut</a>
                <?php if ($tache['statut'] != 'terminée') : ?>
                    |<a href="page/modifier.php?id=<?= $tache['id']; ?>">Modifier</a>
                <?php endif; ?>
                
                | <a href="traitement/supprimer_tache.php?id=<?= $tache['id']; ?>"
                     onclick="return confirm('Supprimer cette tâche ?');">Supprimer</a>
            </td>
        </tr>

    <?php endforeach; ?>

    </tbody>
</table>
<?php endif; ?>

</body>
</html>
