<?php
// ==========================================
// 0. Paramètres généraux
// ==========================================
date_default_timezone_set('Africa/Porto-Novo');
session_start();

include_once("connexion.php");
include("config_systeme.php");

// ==========================================
// 1. Vérification de connexion
// ==========================================
if (!isset($_SESSION['id_etudiant'])) {
    header("Location: index.php");
    exit;
}

$id_etudiant = $_SESSION['id_etudiant'];

// ==========================================
// 2. Récupération de la classe et infos étudiant
// ==========================================
$stmt = $connect->prepare("SELECT classe_id, nom, prenom FROM etudiants WHERE id_etudiant = ? LIMIT 1");
$stmt->bind_param("i", $id_etudiant);
$stmt->execute();
$row = $stmt->get_result()->fetch_assoc();

$id_classe = $row['classe_id'] ?? null;
$_SESSION['id_classe'] = $id_classe;
$_SESSION['prenom'] = $row['prenom'] ?? '';
$_SESSION['nom'] = $row['nom'] ?? '';

// ==========================================
// 3. Vérification des paramètres du vote
// ==========================================
$vote = null;
$voteActif = false;
$voteFini = false;
$voteNul = false;
$voteMessage = "";

if ($id_classe) {
    $stmtVote = $connect->prepare("SELECT debut_vote, fin_vote, statut
        FROM parametres_vote
        WHERE id_classe = ?
        ORDER BY id_vote DESC
        LIMIT 1
    ");
    $stmtVote->bind_param("i", $id_classe);
    $stmtVote->execute();
    $vote = $stmtVote->get_result()->fetch_assoc();

    if ($vote) {
        $now = new DateTime();
        $debut = new DateTime($vote['debut_vote']);
        $fin = new DateTime($vote['fin_vote']);
        $statut = $vote['statut']; // ouvert, ferme, nul

        if ($statut === 'nul') {
            $voteNul = true;
        } elseif ($statut === 'ouvert' && $now >= $debut && $now <= $fin) {
            $voteActif = true;
        } elseif ($statut === 'ferme' || $now > $fin) {
            $voteFini = true;
        } elseif ($now < $debut) {
            $voteMessage = "Le vote n'est pas encore ouvert pour votre classe.";
        }
    } else {
        $voteMessage = "L’administrateur n’a pas encore configuré cette élection.";
    }
}

// ==========================================
// 4. Vérification des votes déjà effectués
// ==========================================
$vote1_deja = null;
$vote2_deja = null;

if ($id_etudiant) {
    $stmtCheck = $connect->prepare("
        SELECT candidat_1er_id, candidat_2e_id
        FROM vote
        WHERE votant_id = ?
    ");
    $stmtCheck->bind_param("i", $id_etudiant);
    $stmtCheck->execute();
    $votesExistant = $stmtCheck->get_result()->fetch_assoc();

    $vote1_deja = $votesExistant['candidat_1er_id'] ?? null;
    $vote2_deja = $votesExistant['candidat_2e_id'] ?? null;
}

// Vérifie si des postes sont nuls
$vote1_nul = ($vote1_deja === 0);
$vote2_nul = ($vote2_deja === 0);

// Détermination si l'étudiant peut voter sur chaque poste
$peut_voter1 = (!$vote1_deja || $vote1_nul) && ($voteActif || $voteNul);
$peut_voter2 = (!$vote2_deja || $vote2_nul) && ($voteActif || $voteNul);

// Bloquer si tous les postes sont valides (vote terminé pour cet étudiant)
if (($vote1_deja && !$vote1_nul) && ($vote2_deja && !$vote2_nul) && !$voteActif && !$voteNul) {
    header("Location: acceuil.php");
    exit;
}

// ==========================================
// 5. Récupération des candidats
// ==========================================
$candidats1 = [];
$candidats2 = [];

if ($id_classe) {
    // 1er responsable
    $stmt1 = $connect->prepare("
        SELECT e.id_etudiant, e.nom, e.prenom, c.id_candidature
        FROM candidatures c
        JOIN etudiants e ON c.etudiant_id = e.id_etudiant
        WHERE c.id_classe = ? AND c.poste = 1
    ");
    $stmt1->bind_param("i", $id_classe);
    $stmt1->execute();
    $candidats1 = $stmt1->get_result()->fetch_all(MYSQLI_ASSOC);

    // 2e responsable
    $stmt2 = $connect->prepare("SELECT e.id_etudiant, e.nom, e.prenom, c.id_candidature
        FROM candidatures c
        JOIN etudiants e ON c.etudiant_id = e.id_etudiant
        WHERE c.id_classe = ? AND c.poste = 2
    ");
    $stmt2->bind_param("i", $id_classe);
    $stmt2->execute();
    $candidats2 = $stmt2->get_result()->fetch_all(MYSQLI_ASSOC);
}

// ==========================================
// 6. Stockage des informations utiles pour la page
// ==========================================
$_SESSION['vote_actif'] = $voteActif;
$_SESSION['vote_fini'] = $voteFini;
$_SESSION['vote_nul'] = $voteNul;
$_SESSION['vote_message'] = $voteMessage;

$_SESSION['peut_voter1'] = $peut_voter1;
$_SESSION['peut_voter2'] = $peut_voter2;

$_SESSION['candidats1'] = $candidats1;
$_SESSION['candidats2'] = $candidats2;
$_SESSION['nom_classe'] = $nom_classe ?? 'Non définie';


$nom_classe = 'Non définie';
if ($id_classe) {
    $stmt2 = $connect->prepare("SELECT nom_classe FROM classes WHERE id_classe = ? LIMIT 1");
    $stmt2->bind_param("i", $id_classe);
    $stmt2->execute();
    $res2 = $stmt2->get_result();
    if ($cl = $res2->fetch_assoc()) {
        $nom_classe = $cl['nom_classe'] ?? 'Non définie';
    }
}

?>




<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Vote - <?= htmlspecialchars($nom_classe); ?></title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>


  <!-- NAVBAR USER -->
    <nav class="navbar navbar-expand-lg navbar-light bg-white shadow-sm sticky-top">
    <div class="container">
        
        <!-- Logo / Nom système -->
        <a class="navbar-brand fw-bold text-success" href="accueil.php">
        <?= htmlspecialchars($nom_systeme ?? 'Sɔ́mí Sɔ́mí'); ?>
        </a>

        <!-- Bouton mobile -->
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#userNav">
        <span class="navbar-toggler-icon"></span>
        </button>

        <!-- Menu -->
        <div class="collapse navbar-collapse" id="userNav">
        <ul class="navbar-nav ms-auto mb-2 mb-lg-0">

            <li class="nav-item">
            <a class="nav-link <?= ($page ?? '') === 'acceuil' ? 'active fw-bold text-success' : '' ?>" href="acceuil.php">
                Accueil
            </a>
            </li>

            <li class="nav-item">
            <a class="nav-link <?= ($page ?? '') === 'candidature' ? 'active fw-bold text-success' : '' ?>" href="candidature.php">
                Candidature
            </a>
            </li>

            <li class="nav-item">
            <a class="nav-link <?= ($page ?? '') === 'classe' ? 'active fw-bold text-success' : '' ?>" href="classe.php">
                Classe
            </a>
            </li>

            <li class="nav-item">
            <a class="nav-link <?= ($page ?? '') === 'resultat' ? 'active fw-bold text-success' : '' ?>" href="resultat.php">
                Résultat
            </a>
            </li>

            <!-- Déconnexion -->
            <li class="nav-item">
            <a class="nav-link text-danger fw-bold" href="logout.php">
                Déconnexion
            </a>
            </li>

        </ul>
        </div>
    </div>
    </nav>


<header>
    <div class="container-fluid bg-success text-center text-white py-5 text-uppercase">
        <h1 class="fw-bolder"><?= htmlspecialchars($nom_systeme); ?></h1>
        <p class="h5">Vote - Classe <?= htmlspecialchars($nom_classe); ?></p>
    </div>
</header>

<section class="container my-5">

    <?php if (isset($_SESSION['error'])): ?>
        <div class="alert alert-danger text-center">
            <?= $_SESSION['error']; unset($_SESSION['error']); ?>
        </div>
    <?php endif; ?>

    <form action="vote.php" method="POST">

        <!-- 1er responsable -->
        <h3 class="text-center mb-4">Vote pour le 1er Responsable</h3>

        <ul class="list-group mb-4">
            <?php if (!empty($candidats1)): ?>
                <?php foreach ($candidats1 as $c): ?>
                    <li class="list-group-item d-flex justify-content-between align-items-center">
                        <span>👤 <?= htmlspecialchars($c['prenom'] . ' ' . $c['nom']); ?></span>
                        <input type="radio"  name="vote1" value="<?= (int) $c['id_candidature']; ?>">
                    </li>
                <?php endforeach; ?>
            <?php else: ?>
                <li class="list-group-item text-center text-muted">
                    Aucun candidat pour ce poste.
                </li>
            <?php endif; ?>
        </ul>

        <!-- 2e responsable -->
        <h3 class="text-center mb-4">Vote pour le 2e Responsable</h3>

        <ul class="list-group mb-4">
            <?php if (!empty($candidats2)): ?>
                <?php foreach ($candidats2 as $c): ?>
                    <li class="list-group-item d-flex justify-content-between align-items-center">
                        <span>👤 <?= htmlspecialchars($c['prenom'] . ' ' . $c['nom']); ?></span>
                        <input  type="radio"  name="vote2"  value="<?= (int) $c['id_candidature']; ?>">
                    </li>
                <?php endforeach; ?>
            <?php else: ?>
                <li class="list-group-item text-center text-muted">
                    Aucun candidat pour ce poste.
                </li>
            <?php endif; ?>
        </ul>

         

        <div class="text-center">
            <button type="submit" class="btn btn-outline-success btn-lg">
                Valider mes votes
            </button>
            <a href="candidature.php" class="btn btn-outline-success btn-lg mx-2 my-4">Ma candidature</a>
            <a href="acceuil.php" class="btn btn-success btn-lg ">Aller à l'accueil</a>
        </div>

    </form>
</section>

<footer class="bg-dark text-white text-center py-4 mt-5">
    <p class="mb-0">© 2025 <?= htmlspecialchars($nom_systeme); ?> — Plateforme de vote universitaire</p>
</footer>
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
