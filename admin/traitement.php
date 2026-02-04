<?php
// traitement.php

if (session_status() == PHP_SESSION_NONE) {
    session_start();
}
include_once("connexion.php"); // Assure-toi que $connect est défini

// --------------------
// AJOUTER UNE CLASSE
// --------------------
if (isset($_POST['ajouter_classe'])) {
    $nom = trim($_POST['nom_classe']);
    if (!empty($nom)) {
        // Vérifier si la classe existe déjà
        $stmt = $connect->prepare("SELECT id_classe FROM classes WHERE nom_classe = ?");
        $stmt->bind_param("s", $nom);
        $stmt->execute();
        $stmt->store_result();

        if ($stmt->num_rows > 0) {
            $_SESSION['error'] = "Cette classe existe déjà.";
        } else {
            $stmt_insert = $connect->prepare("INSERT INTO classes (nom_classe) VALUES (?)");
            $stmt_insert->bind_param("s", $nom);
            if ($stmt_insert->execute()) {
                $_SESSION['success'] = "Classe ajoutée avec succès !";
            } else {
                $_SESSION['error'] = "Erreur lors de l'ajout de la classe.";
            }
        }
        $stmt->close();
    } else {
        $_SESSION['error'] = "Le nom de la classe est requis.";
    }

    header("Location: " . $_SERVER['PHP_SELF']);
    exit;
}

// --------------------
// MODIFIER UNE CLASSE
// --------------------
if (isset($_POST['modifier_classe'])) {
    $id = (int) $_POST['id_classe'];
    $nom = trim($_POST['nom_classe']);

    if (!empty($nom)) {
        $stmt = $connect->prepare("UPDATE classes SET nom_classe = ? WHERE id_classe = ?");
        $stmt->bind_param("si", $nom, $id);
        if ($stmt->execute()) {
            $_SESSION['success'] = "Classe modifiée avec succès !";
        } else {
            $_SESSION['error'] = "Erreur lors de la modification de la classe.";
        }
        $stmt->close();
    } else {
        $_SESSION['error'] = "Le nom de la classe ne peut pas être vide.";
    }

    header("Location: " . $_SERVER['PHP_SELF']);
    exit;
}

// --------------------
// SUPPRIMER UNE CLASSE
// --------------------
if (isset($_GET['supprimer_classe'])) {
    $id = (int) $_GET['supprimer_classe'];

    $stmt = $connect->prepare("DELETE FROM classes WHERE id_classe = ?");
    $stmt->bind_param("i", $id);

    if ($stmt->execute()) {
        $_SESSION['success'] = "Classe supprimée avec succès !";
    } else {
        $_SESSION['error'] = "Erreur lors de la suppression de la classe.";
    }

    $stmt->close();
    header("Location: " . $_SERVER['PHP_SELF']);
    exit;
}
?>
