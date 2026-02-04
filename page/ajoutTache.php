<?php
$message="";
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Ajout de tâche</title>
</head>
<body>

<h1>Ajout de tâche</h1>

<?php if ($message != "") : ?>
    <p style="color: green;"><?= $message ?></p>
<?php endif; ?>

<form method="POST" action="traitement/ajouter_tache.php">
    <div>
        <label>Titre</label>
        <input type="text" name="titre" required>
    </div>

    <div>
        <label>Description</label>
        <input type="text" name="description" required>
    </div>

    <div>
        <label>Priorité</label>
        <select name="priorite">
            <option value="basse">Basse</option>
            <option value="moyenne">Moyenne</option>
            <option value="haute">Haute</option>
        </select>
    </div>

    <div>
        <label>Date limite</label>
        <input type="date" name="date_limite" required>
    </div>

    <div>
        <label>Responsable</label>
        <input type="text" name="responsable" required>
    </div>

    <button type="submit">Ajouter</button>
</form>

</body>
</html>
