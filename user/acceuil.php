<?php 
    date_default_timezone_set('Africa/Porto-Novo');

session_start();
$page = 'acceuil';
include_once("connexion.php");
include("config_systeme.php");

// Vérifie que l’étudiant est connecté
if (!isset($_SESSION['id_etudiant'])) {
    header("Location: index.php");
    exit;
}

// Si l'étudiant n'a pas encore choisi sa classe, on le redirige
if (!isset($_SESSION['id_classe']) || empty($_SESSION['id_classe'])) {
    header("Location: accueil_general.php");
    exit;
}

$id_classe = $_SESSION['id_classe'];
$id_etudiant = $_SESSION['id_etudiant'];

// Récupérer le nom de la classe
$nom_classe = "Non définie";
if ($id_classe > 0) {
    $stmt = $connect->prepare("SELECT nom_classe FROM classes WHERE id_classe = ?");
    $stmt->bind_param("i", $id_classe);
    $stmt->execute();
    $result = $stmt->get_result();
    if ($row = $result->fetch_assoc()) {
        $nom_classe = $row['nom_classe'];
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Accueil - <?= htmlspecialchars($nom_classe); ?></title>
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


    <header class="bg-success text-white text-center py-5 shadow">
        <h1 class="display-3 fw-bold"><?= htmlspecialchars($nom_systeme); ?></h1>
        <p class="lead">Vote en ligne pour élire vos responsables de classe</p>
    </header>

    <section class="container text-center my-5">
        <h2 class="fw-bold text-success mb-3">
            Bienvenue <?= htmlspecialchars($_SESSION['prenom']) ?> <?= htmlspecialchars($_SESSION['nom']) ?> !
        </h2>
        <p class="fs-5 text-muted">
            Vous êtes dans la classe : <strong><?= htmlspecialchars($nom_classe); ?></strong>
        </p>
    </section>

    <section class="container text-center my-4">
        <a href="candidature.php" class="btn btn-outline-success btn-lg my-2 mx-2">Ma candidature</a>
        <a href="classe.php" class="btn btn-success btn-lg my-2 mx-2">Voir ma classe</a> 
        <a href="resultat.php" class="btn btn-success mx-2 btn-lg">Sondage</a>
    </section>

    <footer class="bg-dark text-white text-center py-4 mt-5">
        <p class="mb-0">© 2025 sɔ́mí sɔ́mí — Plateforme de vote universitaire</p>
    </footer>
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
