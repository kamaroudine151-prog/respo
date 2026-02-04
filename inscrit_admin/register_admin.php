<?php
session_start();
include("connexion.php");

// Vérifier si le formulaire a été soumis
if (!isset($_POST['submit'])) {
    $_SESSION['error'] = "Formulaire invalide.";
    header("Location: index.php");
    exit;
}

// Récupérer et nettoyer les données du formulaire
$nom = trim($_POST['nom']);
$prenom = trim($_POST['prenom']);
$email = trim($_POST['email']);
$password = $_POST['password'];
$confirm = $_POST['confirm_password'];

// 🔹 Vérifications
if (strlen($password) < 6) {
    $_SESSION['error'] = "Le mot de passe doit contenir au moins 6 caractères.";
    header("Location: index.php");
    exit;
}

if ($password !== $confirm) {
    $_SESSION['error'] = "Les mots de passe ne correspondent pas.";
    header("Location: index.php");
    exit;
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $_SESSION['error'] = "Adresse email invalide.";
    header("Location: index.php");
    exit;
}

// 🔹 Vérifier si l'email existe déjà
$stmt = $connect->prepare("SELECT id_admin FROM admins WHERE email = ?");
$stmt->bind_param("s", $email);
$stmt->execute();
$stmt->store_result();
if ($stmt->num_rows > 0) {
    $_SESSION['error'] = "Cet email est déjà utilisé.";
    $stmt->close();
    header("Location: index.php");
    exit;
}
$stmt->close();

// 🔹 Hash du mot de passe
$hash = password_hash($password, PASSWORD_DEFAULT);

// 🔹 Insertion dans la BDD
$stmt = $connect->prepare("INSERT INTO admins (nom, prenom, email, mot_de_passe) VALUES (?, ?, ?, ?)");
$stmt->bind_param("ssss", $nom, $prenom, $email, $hash);

if ($stmt->execute()) {
    // 🔹 Connexion automatique après inscription
    $_SESSION['admin_id'] = $connect->insert_id; // ID de l'admin créé
    $_SESSION['admin_nom'] = $nom;
    $_SESSION['admin_prenom'] = $prenom;

    $_SESSION['success'] = "Compte créé avec succès !";
    header("Location: ../admin/acceuil.php"); // Redirection vers dossier admin
    exit;
} else {
    $_SESSION['error'] = "Erreur lors de l'inscription.";
    header("Location: index.php");
    exit;
}
