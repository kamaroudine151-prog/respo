<?php
session_start();
include("check_systeme.php");

/* =========================
   1. Sécurité : étudiant connecté
========================= */
if (!isset($_SESSION['id_etudiant'], $_SESSION['id_classe'])) {
    header("Location: index.php");
    exit;
}

$id_etudiant = (int) $_SESSION['id_etudiant'];
$id_classe   = (int) $_SESSION['id_classe'];

/* =========================
   2. Votes envoyés (peuvent être null)
========================= */
$vote1 = isset($_POST['vote1']) ? (int) $_POST['vote1'] : null;
$vote2 = isset($_POST['vote2']) ? (int) $_POST['vote2'] : null;

/* =========================
   3. Vérifier les votes déjà existants
========================= */
$stmtCheck = $connect->prepare("
    SELECT candidat_1er_id, candidat_2e_id
    FROM vote
    WHERE votant_id = ?
    LIMIT 1
");
$stmtCheck->bind_param("i", $id_etudiant);
$stmtCheck->execute();
$ancienVote = $stmtCheck->get_result()->fetch_assoc();

$vote1_deja = $ancienVote['candidat_1er_id'] ?? null;
$vote2_deja = $ancienVote['candidat_2e_id'] ?? null;

$vote1_nul = ($vote1_deja === 0);
$vote2_nul = ($vote2_deja === 0);

/* =========================
   4. Déterminer ce que l’étudiant peut voter
========================= */
$peut_voter1 = (!$vote1_deja || $vote1_nul);
$peut_voter2 = (!$vote2_deja || $vote2_nul);

/* =========================
   5. Vérification logique du formulaire
========================= */

// Aucun poste autorisé
if (!$peut_voter1 && !$peut_voter2) {
    $_SESSION['error'] = "Vous avez déjà voté pour tous les postes.";
    header("Location: classe.php");
    exit;
}

// Poste 1 autorisé mais non rempli
if ($peut_voter1 && $vote1 === null) {
    $_SESSION['error'] = "Veuillez voter pour le poste de 1er responsable.";
    header("Location: classe.php");
    exit;
}

// Poste 2 autorisé mais non rempli
if ($peut_voter2 && $vote2 === null) {
    $_SESSION['error'] = "Veuillez voter pour le poste de 2e responsable.";
    header("Location: classe.php");
    exit;
}

/* =========================
   6. Mise à jour ou insertion du vote
========================= */

if ($ancienVote) {
    // Mise à jour partielle (revote après nul)
    $stmtUpdate = $connect->prepare("
        UPDATE vote
        SET 
            candidat_1er_id = IF(? IS NOT NULL, ?, candidat_1er_id),
            candidat_2e_id  = IF(? IS NOT NULL, ?, candidat_2e_id)
        WHERE votant_id = ?
    ");
    $stmtUpdate->bind_param(
        "iiiii",
        $vote1, $vote1,
        $vote2, $vote2,
        $id_etudiant
    );
    $stmtUpdate->execute();
} else {
    // Premier vote
    $stmtInsert = $connect->prepare("
        INSERT INTO vote (votant_id, candidat_1er_id, candidat_2e_id)
        VALUES (?, ?, ?)
    ");
    $stmtInsert->bind_param("iii", $id_etudiant, $vote1, $vote2);
    $stmtInsert->execute();
}

/* =========================
   7. Succès
========================= */
header("Location: merci.php");
exit;
