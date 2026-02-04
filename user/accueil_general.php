<?php
date_default_timezone_set('Africa/Porto-Novo');
session_start();
include_once("connexion.php");
include("config_systeme.php");

$id_etudiant = $_SESSION['id_etudiant'] ?? null;
if (!$id_etudiant) {
    header("Location: index.php");
    exit;
}

// ---------------------------
// 1. Récupération classe étudiant
// ---------------------------
$stmt = $connect->prepare("SELECT classe_id FROM etudiants WHERE id_etudiant = ?");
$stmt->bind_param("i", $id_etudiant);
$stmt->execute();
$result = $stmt->get_result();
$etudiant = $result->fetch_assoc();

$classe_id = $etudiant['classe_id'] ?? null;
//$a_vote = $etudiant['a_vote'] ?? 0; // 1 si l'étudiant a déjà voté

$_SESSION['id_classe'] = $classe_id;

// ---------------------------
// 2. Soumission du formulaire de choix de classe
// ---------------------------
$message = "";
$error = "";

if (isset($_POST['choisir_classe'])) {
    if (!empty($classe_id)) {
        $error = "Vous avez déjà choisi votre classe et ne pouvez pas la modifier.";
    } else {
        $classeChoisie = intval($_POST['id_classe']);
        if ($classeChoisie > 0) {
            $stmt = $connect->prepare("UPDATE etudiants SET classe_id = ? WHERE id_etudiant = ?");
            $stmt->bind_param("ii", $classeChoisie, $id_etudiant);
            $stmt->execute();
            $_SESSION['id_classe'] = $classeChoisie;
            $classe_id = $classeChoisie;
            $message = "✅ Classe enregistrée. En attente de programmation du vote.";
        } else {
            $error = "Veuillez sélectionner une classe valide.";
        }
    }
}

// ---------------------------
// 3. Vérification état du vote pour la classe
// ---------------------------

$vote = null;

$voteActif = false;   // vote en cours
$voteFini  = false;   // vote terminé
$voteNul   = false;   // vote annulé / nul
$voteAVenir = false; // vote programmé mais pas encore ouvert

$now = new DateTime(); // temps actuel UNE SEULE FOIS

if (!empty($classe_id)) {

    $stmtVote = $connect->prepare("SELECT debut_vote, fin_vote, statut
        FROM parametres_vote
        WHERE id_classe = ?
        ORDER BY id_vote DESC
        LIMIT 1
    ");
    $stmtVote->bind_param("i", $classe_id);
    $stmtVote->execute();
    $resultVote = $stmtVote->get_result();

    if ($resultVote && $resultVote->num_rows === 1) {

        $vote = $resultVote->fetch_assoc();

        $debut = new DateTime($vote['debut_vote']);
        $fin   = new DateTime($vote['fin_vote']);
        $statut = $vote['statut']; // ex: en_cours, ferme, nul

        // 1️⃣ Vote annulé / nul
        if ($statut === 'nul') {
            $voteNul = true;
        }

        // 2️⃣ Vote en cours (LOGIQUE TEMPORELLE)
        elseif ($now >= $debut && $now <= $fin) {
            $voteActif = true;
        }

        // 3️⃣ Vote terminé
        elseif ($now > $fin) {
            $voteFini = true;
        }

        // 4️⃣ Vote programmé mais pas encore ouvert
        elseif ($now < $debut) {
            $voteAVenir = true;
        }
    }
}


// ---------------------------
// 4. Gestion redirection ou affichage
// ---------------------------

// ✅ Vote EN COURS → accès direct au vote
if ($voteActif) {
    header("Location: acceuil.php");
    exit;
}

// ⏳ Vote à venir
if ($voteAVenir) {
    $message = "⏳ Le vote n'est pas encore ouvert pour votre classe.";
}

// 🛑 Vote terminé
if ($voteFini) {
    $message = "🗳️ Le vote est terminé. Vous pouvez consulter les résultats.";
    header("Location: resultat.php");
    exit;
}

// 🔁 Vote nul / réactivé
$autoriseVoteSeul = false;

if ($voteNul) {
    // l'étudiant peut voter mais PAS se porter candidat
    $autoriseVoteSeul = true;
}


// ---------------------------
// 5. Récupération des classes pour le formulaire
// ---------------------------
$classes = [];
$resultClasses = $connect->query("SELECT * FROM classes ORDER BY nom_classe ASC");
if ($resultClasses) {
    $classes = $resultClasses->fetch_all(MYSQLI_ASSOC);
}
?>


<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Choisir sa classe - <?= htmlspecialchars($nom_systeme); ?></title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
 


<header class="bg-success text-white text-center py-5">
    <h1 class="display-3 fw-bold"><?= htmlspecialchars($nom_systeme); ?></h1>
    <p class="lead">
        Bienvenue <?= htmlspecialchars($_SESSION['prenom']) ?> <?= htmlspecialchars($_SESSION['nom']) ?>
    </p>
</header>

<section class="container my-5">

    <?php if (!empty($error)): ?>
        <div class="alert alert-danger text-center"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>

    <?php if (!empty($message)): ?>
        <div class="alert alert-warning text-center"><?= htmlspecialchars($message) ?></div>
    <?php endif; ?>

    <div class="card shadow p-4">

        <h3 class="text-center mb-4">Sélection de votre classe</h3>

        <form method="POST" class="text-center">

            <div class="mb-4">
                <select name="id_classe" class="form-select w-50 mx-auto" required <?= !empty($classe_id) ? 'disabled' : ''; ?>>
                    <option value="">-- Sélectionner une classe --</option>
                    <?php foreach ($classes as $cl): ?>
                        <option value="<?= $cl['id_classe']; ?>" <?= ($classe_id == $cl['id_classe']) ? 'selected' : ''; ?>>
                            <?= htmlspecialchars($cl['nom_classe']); ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <button type="submit" name="choisir_classe" class="btn btn-success btn-lg" <?= !empty($classe_id) ? 'disabled' : ''; ?>>
                Valider ma classe
            </button>

        </form>

        <?php if (!empty($classe_id)): ?>
            <div class="text-center mt-4 text-muted">
                ⏳ Votre classe est enregistrée.<br>
                Vous pourrez accéder au vote dès que l’administration l’activera.
            </div>
        <?php endif; ?>

    </div>

</section>

<footer class="bg-dark text-white text-center py-4 mt-5">
    © 2025 <?= htmlspecialchars($nom_systeme); ?> — Plateforme de vote universitaire
</footer>

</body>
</html>
