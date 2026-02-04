<?php
session_start();
session_regenerate_id(true);  
include("config_systeme.php");
 
?>


<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Tableau de bord - Administrateur</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

  <!-- Navbar -->
  <nav class="navbar navbar-expand-lg navbar-dark bg-success">
    <div class="container-fluid">
      <a class="navbar-brand fw-bold text-uppercase" href="#"><?= htmlspecialchars($nom_systeme); ?> Admin</a>
      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
        <span class="navbar-toggler-icon"></span>
      </button>
      <div class="collapse navbar-collapse" id="navbarNav">
        <ul class="navbar-nav ms-auto">
          <li class="nav-item"><a class="nav-link active fw-bold text-success" href="#">Accueil</a></li>
          <li class="nav-item"><a class="nav-link" href="etudiant.php">Étudiants</a></li>
          <li class="nav-item"><a class="nav-link" href="candidature.php">Candidatures</a></li>
          <li class="nav-item"><a class="nav-link" href="resultat.php">Résultats</a></li>
          <li class="nav-item"><a class="nav-link" href="parametre.php">Paramètres</a></li>
          <li class="nav-item"><a class="nav-link text-warning fw-bold" href="logout.php">Déconnexion</a></li>
        </ul>
      </div>
    </div>
  </nav>

  <!-- Section principale -->
  <header class="text-center bg-white shadow-sm py-5 mb-4">
    <h1 class="fw-bold text-success">Bienvenue, Administrateur 👋</h1>
    <p class="lead text-secondary">Gérez les utilisateurs, les candidatures, les votes et les résultats depuis ce tableau de bord.</p>
  </header>

  <!-- Tableau de bord -->
<section class="container my-5">
  <div class="row g-4">

    <!-- Étudiants -->
    <div class="col-md-4">
      <div class="card shadow h-100 border-success">
        <div class="card-body text-center">
          <h5 class="card-title text-success fw-bold">Gestion des étudiants</h5>
          <p class="card-text text-muted">
            Consultez, ajoutez ou supprimez des étudiants inscrits dans le système.
          </p>
          <a href="etudiant.php" class="btn btn-success">Gérer</a>
        </div>
      </div>
    </div>

    <!-- Candidatures -->
    <div class="col-md-4">
      <div class="card shadow h-100 border-primary">
        <div class="card-body text-center">
          <h5 class="card-title text-primary fw-bold">Gestion des candidatures</h5>
          <p class="card-text text-muted">
            Validez ou refusez les candidatures proposées par les étudiants.
          </p>
          <a href="candidature.php" class="btn btn-primary">Gérer</a>
        </div>
      </div>
    </div>

    <!-- Résultats -->
    <div class="col-md-4">
      <div class="card shadow h-100 border-info">
        <div class="card-body text-center">
          <h5 class="card-title text-info fw-bold">Résultats</h5>
          <p class="card-text text-muted">
            Consultez les résultats des votes ou programmez leur publication.
          </p>
          <a href="resultat.php" class="btn btn-info text-white">Voir</a>
        </div>
      </div>
    </div>

    <!-- Paramètres -->
    <div class="col-md-12">
      <div class="card shadow h-100 border-secondary">
        <div class="card-body text-center">
          <h5 class="card-title text-secondary fw-bold">Paramètres du système</h5>
          <p class="card-text text-muted">
            Configurez les périodes de vote et les paramètres généraux du système.
          </p>
          <a href="parametre.php" class="btn btn-secondary">Configurer</a>
        </div>
      </div>
    </div>

  </div>
</section>

  <!-- Footer -->
  <footer class="bg-dark text-white text-center py-3 mt-5">
    <p class="mb-0">&copy; 2025 <?= htmlspecialchars($nom_systeme); ?> | Espace Administrateur</p>
  </footer>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
