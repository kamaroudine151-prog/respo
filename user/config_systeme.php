<?php
// config_systeme.php
include_once("connexion.php"); // connexion à la BDD

// Récupérer le nom du système depuis la table parametres_systeme
$nom_systeme = 'Sɔ́mí Sɔ́mí'; // valeur par défaut

$result = $connect->query("SELECT nom_systeme FROM parametres_systeme LIMIT 1");
if ($result && $row = $result->fetch_assoc()) {
    $nom_systeme = $row['nom_systeme'];
}
?>
