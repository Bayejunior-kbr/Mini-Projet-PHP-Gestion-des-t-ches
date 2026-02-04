<?php
if (!isset($_GET['id'])) {
    die("ID manquant");
}
$id = (int) $_GET['id'];
$fichier = "../data/taches.json";
if (!file_exists($fichier)) {
    die("Fichier JSON introuvable");
}
$taches = json_decode(file_get_contents($fichier), true);
if (!is_array($taches)) {
    $taches = [];
}


$taches = array_filter($taches, function ($t) use ($id) {
    if (!is_array($t)) {
        return true; 
    }
    return $t['id'] != $id;
});
$taches = array_values($taches);
file_put_contents(
    $fichier,
    json_encode($taches, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE)
);
header("Location: ../?page=acceuil");
exit;
