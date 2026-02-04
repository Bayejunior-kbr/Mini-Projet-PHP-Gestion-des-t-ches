<?php
if (!isset($_POST['id'])) die("ID manquant");

$id = (int) $_POST['id'];
$fichier = "../data/taches.json";

$taches = json_decode(file_get_contents($fichier), true);

foreach ($taches as &$t) {
    if ($t['id'] === $id) {
        $t['titre'] = $_POST['titre'];
        $t['description'] = $_POST['description'];
        $t['priorite'] = $_POST['priorite'];
        $t['date_limite'] = $_POST['date_limite'];
        $t['responsable'] = $_POST['responsable'];
        break;
    }
}

file_put_contents($fichier, json_encode($taches, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));

header("Location: ../?pages=acceuil.php");
exit;
?>