<?php
session_start();
session_regenerate_id(true);  

//require_once("connexion.php"); // connexion à la BDD
include("config_systeme.php");

 

?>

<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Espace étudiant — <?= htmlspecialchars($nom_systeme); ?></title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="style.css">
</head>
<body>

<!-- NAVBAR -->
<nav class="navbar navbar-expand-lg navbar-light bg-white shadow-sm sticky-top">
  <div class="container">
    <a class="navbar-brand fw-bold text-success" href="acceuil.php"><?= htmlspecialchars($nom_systeme); ?></a>
    <div class="collapse navbar-collapse">
      <ul class="navbar-nav ms-auto">
        <li class="nav-item"><a class="nav-link" href="acceuil.php">Accueil</a></li>
        <li class="nav-item"><a class="nav-link active fw-bold text-success" href="etudiant.php">Étudiants</a></li>
        <li class="nav-item"><a class="nav-link" href="candidature.php">Candidatures</a></li>
        <li class="nav-item"><a class="nav-link" href="resultat.php">Résultats</a></li>
        <li class="nav-item"><a class="nav-link" href="parametre.php">Paramètres</a></li>
        <li class="nav-item"><a class="nav-link text-danger fw-bold" href="logout.php">Déconnexion</a></li>
      </ul>
    </div>
  </div>
</nav>

<header class="header-hero mb-4">
  <div class="container">
    <h1 class="fw-bolder mb-2">Espace étudiant</h1>
    <p class="lead mb-0">Consultez les classes et leurs étudiants.</p>
  </div>
</header>

<main class="container mb-5">

  <!-- Choix classe -->
  <section class="row mb-4">
    <div class="col-md-6 mx-auto">
      <form method="GET" class="d-flex">
        <select name="classe" class="form-select me-2" required>
          <option value="">-- Choisir une classe --</option>
          <?php
          $req = $connect->query("SELECT * FROM classes ORDER BY nom_classe");
          while ($cls = $req->fetch_assoc()) {
              $selected = (isset($_GET['classe']) && $_GET['classe'] == $cls['id_classe']) ? 'selected' : '';
              echo "<option value='{$cls['id_classe']}' $selected>{$cls['nom_classe']}</option>";
          }
          ?>
        </select>
        <button type="submit" class="btn btn-success">Afficher</button>
      </form>
    </div>
  </section>

  <?php
  if (isset($_GET['classe']) && !empty($_GET['classe'])) {
      $id_classe = intval($_GET['classe']);
      $etudiants = $connect->query("SELECT e.*, c.poste
        FROM etudiants e
        LEFT JOIN candidatures c ON e.id_etudiant = c.etudiant_id
        WHERE e.classe_id = $id_classe
        ORDER BY e.nom, e.prenom
");

      $nomClasse = $connect->query("SELECT nom_classe FROM classes WHERE id_classe = $id_classe")->fetch_assoc()['nom_classe'];
  ?>
  <div class="card shadow-sm">
    <div class="card-body">
      <h5 class="card-title text-success">Étudiants de la classe : <?= htmlspecialchars($nomClasse) ?></h5>
      <table class="table table-striped table-hover mt-3">
        <thead>
          <tr>
            <th>#</th>
            <th>Nom et prénom</th>
            <th>Email</th>
            <th>Statut</th>
          </tr>
        </thead>
        <tbody>
          <?php
          $i = 1;
          while ($row = $etudiants->fetch_assoc()) {
              echo "<tr>
                <td>{$i}</td>
                <td>{$row['nom']} {$row['prenom']}</td>
                <td>{$row['email']}</td>
                <td>";
              if (!empty($row['poste']) && $row['poste'] === 'valide') {
                  echo "<span class='badge bg-success'>Candidat ({$row['poste']})</span>";
              } else {
                  echo "<span class='text-muted'>Étudiant</span>";
              }
              echo "</td></tr>";
              $i++;
          }
          ?>
        </tbody>
      </table>
    </div>
  </div>
  <?php } ?>

</main>

<footer class="text-center py-3 border-top">
  <p class="mb-0">© 2025 <strong><?= htmlspecialchars($nom_systeme); ?></strong> — Plateforme de vote universitaire</p>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
