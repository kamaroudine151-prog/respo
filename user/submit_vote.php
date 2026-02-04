<?php
session_start();
include("connexion.php");

if (!isset($_SESSION['id_etudiant'])) {
    header("Location: index.php");
    exit;
}

$id_etudiant = $_SESSION['id_etudiant'];
$id_classe = $_SESSION['id_classe'];

// Vérifie que les votes ont été envoyés
if (!isset($_POST['vote1']) || !isset($_POST['vote2'])) {
    $_SESSION['error'] = "Veuillez sélectionner un candidat pour chaque poste.";
    header("Location: classe.php");
    exit;
}

$vote1 = intval($_POST['vote1']);
$vote2 = intval($_POST['vote2']);

// Vérifier si l'étudiant a déjà voté pour ces postes dans cette classe
$stmt = $connect->prepare("SELECT * FROM votes WHERE id_etudiant = ? AND poste IN (1,2) AND id_classe = ?");
$stmt->bind_param("ii", $id_etudiant, $id_classe);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows > 0) {
    $_SESSION['error'] = "Vous avez déjà voté pour cette classe.";
    header("Location: classe.php");
    exit;
}

// Insérer le vote pour le poste 1
$stmt1 = $connect->prepare("INSERT INTO votes (etudiant_id, id_classe, id_candidature, poste) VALUES (?, ?, ?, 1)");
$stmt1->bind_param("iii", $id_etudiant, $id_classe, $vote1);
$stmt1->execute();

// Insérer le vote pour le poste 2
$stmt2 = $connect->prepare("INSERT INTO votes (etudiant_id, id_classe, id_candidature, poste) VALUES (?, ?, ?, 2)");
$stmt2->bind_param("iii", $id_etudiant, $id_classe, $vote2);
$stmt2->execute();

$_SESSION['success'] = "✅ Merci ! Votre vote a bien été enregistré.";
header("Location: merci.php");
exit;
?>
