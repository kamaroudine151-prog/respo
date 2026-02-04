<?php
session_start();
include("connexion.php");

// Vérifie que le formulaire a été soumis
if (!isset($_POST['submit'])) {
    $_SESSION['error'] = "Formulaire invalide.";
    header("Location: index.php");
    exit;
}

$nom = trim($_POST['nom'] ?? '');
$prenom = trim($_POST['prenom'] ?? '');
$email = trim($_POST['email'] ?? '');

// Vérification des champs
if ($nom === '' || $prenom === '' || $email === '') {
    $_SESSION['error'] = "Tous les champs sont obligatoires.";
    header("Location: index.php");
    exit;
}

// Vérifie si un étudiant avec le même email existe déjà
$check = $connect->prepare("SELECT * FROM etudiants WHERE email = ?");
$check->bind_param("s", $email);
$check->execute();
$result = $check->get_result();

if ($result->num_rows > 0) {
    // L'étudiant existe déjà
    $etudiant = $result->fetch_assoc();

    // On initialise la session
    $_SESSION['id_etudiant'] = $etudiant['id_etudiant'];
    $_SESSION['nom'] = $etudiant['nom'];
    $_SESSION['prenom'] = $etudiant['prenom'];
    $_SESSION['id_classe'] = $etudiant['id_classe']; // peut être null si non choisi

    $_SESSION['success'] = "Bienvenue à nouveau, " . htmlspecialchars($etudiant['prenom']) . " !";

    // Redirection vers la page générale si classe non choisie
    if (empty($_SESSION['id_classe'])) {
        header("Location: accueil_general.php");
    } else {
        header("Location: acceuil.php");
    }
    exit;
} else {
    // Sinon, on l’insère dans la BDD (classe pas encore choisie)
    $stmt = $connect->prepare("INSERT INTO etudiants (nom, prenom, email) VALUES (?, ?, ?)");
    $stmt->bind_param("sss", $nom, $prenom, $email);

    if ($stmt->execute()) {
        $id_etudiant = $connect->insert_id;

        // Initialisation session
        $_SESSION['id_etudiant'] = $id_etudiant;
        $_SESSION['nom'] = $nom;
        $_SESSION['prenom'] = $prenom;
        $_SESSION['id_classe'] = null; // pas encore choisi

        $_SESSION['success'] = "Compte créé avec succès !";

        // Redirection vers la page générale pour choisir sa classe
        header("Location: accueil_general.php");
        exit;
    } else {
        $_SESSION['error'] = "Erreur : " . $stmt->error;
        header("Location: index.php");
        exit;
    }
}
?>
