<?php
// Lire le fichier JSON
$fichier = "data/taches.json";
if (file_exists($fichier)) {
    $taches = json_decode(file_get_contents($fichier), true);
} else {
    $taches = [];
}
$total = count($taches);
$terminees = 0;
$retard = 0;
foreach ($taches as $t) {
    if ($t['statut'] === 'terminée') {
        $terminees++;
    }
    if (
        $t['statut'] !== 'terminée' &&
        strtotime($t['date_limite']) < strtotime(date('Y-m-d'))
    ) {
        $retard++;
    }
}
$pourcentage = ($total > 0) ? round(($terminees / $total) * 100, 2) : 0;
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Dashboard</title>
</head>
<body>

<h1>📊 Tableau de bord</h1>

<ul>
    <li><strong>Total tâches :</strong> <?= $total ?></li>
    <li><strong>Tâches terminées :</strong> <?= $terminees ?></li>
    <li><strong>Pourcentage terminées :</strong> <?= $pourcentage ?>%</li>
    <li><strong>Tâches en retard :</strong> <span style="color:red"><?= $retard ?></span></li>
</ul>

<?php if ($retard > 0): ?>
    <p style="color:red; font-weight:bold;">
        ⚠️ Attention : certaines tâches sont en retard !
    </p>
<?php endif; ?>
</body>
</html>
