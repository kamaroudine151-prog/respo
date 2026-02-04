<?php
session_start();
$page = 'candidature';
//include_once("connexion.php");
include("check_systeme.php");
include("config_systeme.php");


// Vérifie que l’étudiant est connecté
if (!isset($_SESSION['id_etudiant'])) {
    header("Location: index.php");
    exit;
}

$id_etudiant = $_SESSION['id_etudiant'];
$nom_complet = $_SESSION['prenom'] . ' ' . $_SESSION['nom'];
$error = '';

// 🔒 VÉRIFICATION : l'étudiant a-t-il déjà voté ?
$stmtVote = $connect->prepare("SELECT id_vote FROM vote WHERE votant_id = ?");
$stmtVote->bind_param("i", $id_etudiant);
$stmtVote->execute();

if ($stmtVote->get_result()->num_rows > 0) {
    // Il a déjà voté → plus de candidature possible
    $_SESSION['error'] = "Vous avez déjà voté. Il n'est plus possible de déposer une candidature.";
    header("Location: acceuil.php");
    exit;
}

// Gestion du formulaire
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // 🔐 Sécurité supplémentaire (au cas où)
    $stmtVote->execute();
    if ($stmtVote->get_result()->num_rows > 0) {
        $_SESSION['error'] = "Action interdite : vous avez déjà voté.";
        header("Location: acceuil.php");
        exit;
    }

    $poste = intval($_POST['poste'] ?? 0);

    if ($poste !== 1 && $poste !== 2) {
        $error = "Veuillez sélectionner un poste valide.";
    } else {

        // Vérifier si l'étudiant a déjà postulé pour ce poste
        $stmtCheck = $connect->prepare(
            "SELECT id_candidature FROM candidatures WHERE etudiant_id = ? AND poste = ?"
        );
        $stmtCheck->bind_param("ii", $id_etudiant, $poste);
        $stmtCheck->execute();

        if ($stmtCheck->get_result()->num_rows > 0) {
            $error = "Vous avez déjà posé votre candidature pour ce poste.";
        } else {

            // Récupérer la classe de l'étudiant
            $stmtClasse = $connect->prepare(
                "SELECT classe_id FROM etudiants WHERE id_etudiant = ?"
            );
            $stmtClasse->bind_param("i", $id_etudiant);
            $stmtClasse->execute();
            $classe = $stmtClasse->get_result()->fetch_assoc();

            if (!$classe) {
                $error = "Classe introuvable pour cet étudiant.";
            } else {
                $id_classe = $classe['classe_id'];

                // Insérer la candidature
                $stmtInsert = $connect->prepare(
                    "INSERT INTO candidatures (etudiant_id, id_classe, poste) VALUES (?, ?, ?)"
                );
                $stmtInsert->bind_param("iii", $id_etudiant, $id_classe, $poste);

                if ($stmtInsert->execute()) {
                    header("Location: classe.php");
                    exit;
                } else {
                    $error = "Erreur lors de la soumission de la candidature.";
                }
            }
        }
    }
}

$stmtParam = $connect->prepare("SELECT statut
    FROM parametres_vote
    WHERE id_classe = ?
    ORDER BY id_vote DESC
    LIMIT 1
");
$stmtParam->bind_param("i", $id_classe);
$stmtParam->execute();
$param = $stmtParam->get_result()->fetch_assoc();

if ($param && in_array($param['statut'], ['ouvert', 'ferme', 'nul'])) {
    $_SESSION['error'] = "Les candidatures sont fermées après le premier tour.";
    header("Location: acceuil.php");
    exit;
}

?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ma candidature</title>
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
        <p class="h5">Soumettez votre candidature</p>
    </div>
</header>

<section class="container my-5 bg-light p-4 shadow rounded">
    <h2 class="text-center mb-4 text-success fw-bold">Formulaire de candidature</h2>

    <?php if (!empty($error)): ?>
        <div class="alert alert-danger text-center">
            <?= htmlspecialchars($error); ?>
        </div>
    <?php endif; ?>

    <form method="POST" class="mx-auto" style="max-width:500px;">
        <div class="mb-3">
            <label class="form-label">Nom complet</label>
            <input type="text" class="form-control"
                   value="<?= htmlspecialchars($nom_complet); ?>" readonly>
        </div>

        <div class="mb-3">
            <label class="form-label">Poste souhaité</label>
            <select name="poste" class="form-select" required>
                <option value="">-- Sélectionnez un poste --</option>
                <option value="1">1er responsable</option>
                <option value="2">2ème responsable</option>
            </select>
        </div>

        <div class="d-grid mt-4">
            <button type="submit" class="btn btn-outline-success btn-lg">
                Soumettre ma candidature
            </button>
            <a href="classe.php" class="btn btn-success btn-lg my-4">
                Voir ma classe
            </a>
        </div>
    </form>
</section>

<footer class="bg-dark text-white text-center py-4 mt-5">
    <p class="mb-0">© 2025 <?= htmlspecialchars($nom_systeme); ?> — Plateforme de vote universitaire</p>
</footer>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
