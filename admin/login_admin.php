<?php
// login_admin.php
session_start();
require_once 'connexion.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: login.php');
    exit;
}

$email = trim($_POST['email'] ?? '');
$pass  = $_POST['passw'] ?? '';

if (!filter_var($email, FILTER_VALIDATE_EMAIL) || empty($pass)) {
    $_SESSION['error'] = "Email ou mot de passe invalide.";
    header('Location: login.php');
    exit;
}

$sql = "SELECT id_admin, nom, prenom, mot_de_passe FROM admins WHERE email = ? LIMIT 1";
$stmt = mysqli_prepare($connect, $sql);
mysqli_stmt_bind_param($stmt, "s", $email);
mysqli_stmt_execute($stmt);
mysqli_stmt_bind_result($stmt, $id_admin, $nom, $prenom, $mot_hash);

if (mysqli_stmt_fetch($stmt)) {
    mysqli_stmt_close($stmt);
    if (password_verify($pass, $mot_hash)) {
        // connexion réussie : stocker les infos en session
        session_regenerate_id(true);
        $_SESSION['admin_id'] = $id_admin;
        $_SESSION['admin_nom'] = $nom;
        $_SESSION['admin_prenom'] = $prenom;
        // Redirection vers le tableau de bord admin 
        header('Location: acceuil.php'); 
        exit;
    } else {
        $_SESSION['error'] = "Email ou mot de passe incorrect.";
        header('Location: login.php');
        exit;
    }
} else {
    mysqli_stmt_close($stmt);
    $_SESSION['error'] = "Email ou mot de passe incorrect.";
    header('Location: login.php');
    exit;
}
