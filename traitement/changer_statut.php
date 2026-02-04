<?php
if (!isset($_GET['id'])) {
    die("ID de tâche manquant !");
}

$id = (int) $_GET['id'];
$fichier = "../data/taches.json";

if (!file_exists($fichier)) {
    die("Fichier JSON introuvable !");
}
$taches = json_decode(file_get_contents($fichier), true);
$trouve = false;
foreach ($taches as &$tache){
    if (isset($tache['id']) && $tache['id'] === $id) {
        $trouve = true;
        switch ($tache['statut']) {
            case 'à faire':
                $tache['statut'] = 'en cours';
                break;
            case 'en cours':
                $tache['statut'] = 'terminée';
                break;
            case 'terminée':
                break;
        }
        break;
    }
}
unset($tache);
if (!$trouve) {
    die("Tâche introuvable !");
}
file_put_contents(
    $fichier,
    json_encode($taches, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE)
);
header("Location: ../?page=acceuil");
exit;
?>
