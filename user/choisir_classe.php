<?php
session_start();
include("connexion.php");

if (!isset($_SESSION['id_etudiant'])) {
    $_SESSION['error'] = "Veuillez vous connecter pour choisir votre classe.";
    header("Location: index.php");
    exit;
}

if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    $_SESSION['error'] = "Classe invalide.";
    header("Location: accueil_general.php");
    exit;
}

$id_classe = intval($_GET['id']);
$id_etudiant = $_SESSION['id_etudiant'];

// Vérifie si la classe existe
$stmt = $connect->prepare("SELECT nom_classe FROM classes WHERE id_classe = ?");
$stmt->bind_param("i", $id_classe);
$stmt->execute();
$result = $stmt->get_result();
if ($row = $result->fetch_assoc()) {
    // Met à jour la classe de l’étudiant
    $update = $connect->prepare("UPDATE etudiants SET classe_id = ? WHERE id_etudiant = ?");
    $update->bind_param("ii", $id_classe, $id_etudiant);
    $update->execute();

    // Stocke en session
    $_SESSION['id_classe'] = $id_classe;

    // Redirection vers la page classe
    header("Location: classe.php");
    exit;
} else {
    $_SESSION['error'] = "Classe introuvable.";
    header("Location: accueil_general.php");
    exit;
}
