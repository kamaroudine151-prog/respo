<?php
session_start();
include("connexion.php");

if (!isset($_POST['submit'])) {
    $_SESSION['error'] = "Formulaire invalide.";
    header("Location: index.php");
    exit;
}

$nom = trim($_POST['nom']);
$prenom = trim($_POST['prenom']);
$email = trim($_POST['email']);
$password = $_POST['password'];
$confirm = $_POST['confirm_password'];

/* Vérifications */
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

/* Vérifier si l'email existe déjà */
$check = $connect->prepare("SELECT id_admin FROM admins WHERE email = ?");
$check->bind_param("s", $email);
$check->execute();
$check->store_result();

if ($check->num_rows > 0) {
    $_SESSION['error'] = "Cet email est déjà utilisé.";
    header("Location: index.php");
    exit;
}

/* Hash du mot de passe */
$hash = password_hash($password, PASSWORD_DEFAULT);

/* Insertion */
$stmt = $connect->prepare(
    "INSERT INTO admins (nom, prenom, email, mot_de_passe) VALUES (?, ?, ?, ?)"
);
$stmt->bind_param("ssss", $nom, $prenom, $email, $hash);

if ($stmt->execute()) {

    /* 🔥 Connexion automatique après inscription */
    $_SESSION['admin_id'] = $stmt->insert_id;
    $_SESSION['admin_nom'] = $nom;
    $_SESSION['admin_prenom'] = $prenom;

    $_SESSION['success'] = "Compte créé avec succès !";
    header("Location: acceuil.php");
    exit;

} else {
    $_SESSION['error'] = "Erreur lors de l'inscription.";
    header("Location: index.php");
    exit;
}
