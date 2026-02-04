<?php
if (!isset($_GET['id'])) die("ID manquant");
$id = (int) $_GET['id'];

$fichier = "../data/taches.json";
$taches = json_decode(file_get_contents($fichier), true);

$tache = null;
foreach ($taches as $t) {
    if ($t['id'] === $id) {
        $tache = $t;
        break;
    }
}
if ($tache === null) die("Tâche introuvable");
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Modifier tâche</title>
</head>
<body>

<h1>Modifier tâche</h1>

<form method="POST" action="../traitement/modifier_tache.php">
    <input type="hidden" name="id" value="<?= $tache['id'] ?>">

    <label>Titre</label>
    <input type="text" name="titre" value="<?= htmlspecialchars($tache['titre']) ?>" required>

    <label>Description</label>
    <input type="text" name="description" value="<?= htmlspecialchars($tache['description']) ?>" required>

    <label>Priorité</label>
    <select name="priorite">
        <option value="basse" <?= $tache['priorite']=='basse'?'selected':'' ?>>Basse</option>
        <option value="moyenne" <?= $tache['priorite']=='moyenne'?'selected':'' ?>>Moyenne</option>
        <option value="haute" <?= $tache['priorite']=='haute'?'selected':'' ?>>Haute</option>
    </select>

    <label>Date limite</label>
    <input type="date" name="date_limite" value="<?= $tache['date_limite'] ?>" required>

    <label>Responsable</label>
    <input type="text" name="responsable" value="<?= htmlspecialchars($tache['responsable']) ?>" required>

    <button type="submit">Modifier</button>
    <a href="?page=acceuil">Annuler</a>
</form>

</body>
</html>
