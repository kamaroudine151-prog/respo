<?php
session_start();

//include_once("connexion.php");
include("config_systeme.php");

date_default_timezone_set('Africa/Porto-Novo');

/* =========================
   1. Récupération des classes
   ========================= */
$classesResult = $connect->query("SELECT id_classe, nom_classe 
    FROM classes 
    ORDER BY nom_classe
");

/* =========================
   2. Fonction de calcul des résultats
   ========================= */
   function calculerResultat(mysqli $connect, int $id_classe, string $champ)
   {
       // Récupère les votes par candidat
       $sql = "SELECT v.$champ AS candidat_id, COUNT(*) AS votes
        FROM vote v
        JOIN etudiants votant ON votant.id_etudiant = v.votant_id
        WHERE votant.classe_id = ?
          AND v.$champ IS NOT NULL
          AND v.$champ <> 0
        GROUP BY v.$champ";

       
       $stmt = $connect->prepare($sql);
       $stmt->bind_param("i", $id_classe);
       $stmt->execute();
       $rows = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
   
       // Aucun vote
       if (empty($rows)) {
           return ['etat' => 'nul'];
       }
   
       // Trouve le max de votes
       $maxVotes = max(array_column($rows, 'votes'));
       $egalites = array_filter($rows, fn($r) => $r['votes'] == $maxVotes);
   
       // Cas égalité
       if (count($egalites) > 1) {
           $candidats = [];
           foreach ($egalites as $eg) {
               $stmt2 = $connect->prepare("SELECT prenom, nom FROM etudiants WHERE id_etudiant = ?");
               $stmt2->bind_param("i", $eg['candidat_id']);
               $stmt2->execute();
               $etu = $stmt2->get_result()->fetch_assoc();
   
               $nom = $etu ? $etu['prenom'].' '.$etu['nom'] : 'Inconnu';
   
               $candidats[] = [
                   'nom'   => $nom,
                   'votes' => $eg['votes']
               ];
           }
   
           return [
               'etat'      => 'egalite',
               'votes'     => $maxVotes,
               'candidats' => $candidats
           ];
       }
   
    // Cas gagnant unique
    $gagnant = array_values($egalites)[0];
    $candidat_id = $gagnant['candidat_id'];

    $stmt2 = $connect->prepare(
        "SELECT prenom, nom FROM etudiants WHERE id_etudiant = ?"
    );
    $stmt2->bind_param("i", $candidat_id);
    $stmt2->execute();
    $etu = $stmt2->get_result()->fetch_assoc();

    $nomComplet = $etu
        ? $etu['prenom'].' '.$etu['nom']
        : 'Inconnu';

    return [
        'etat'  => 'gagnant',
        'nom'   => $nomComplet,
        'votes' => $gagnant['votes']
    ];


    
   }
   
   
/* =========================
   3. Valeurs par défaut (IMPORTANT)
   ========================= */
$premier  = ['etat' => 'nul'];
$deuxieme = ['etat' => 'nul'];
$nomClasse = null;

/* =========================
   4. Traitement si classe sélectionnée
   ========================= */
if (!empty($_GET['classe'])) {

    $id_classe = (int) $_GET['classe'];

    $stmtClasse = $connect->prepare("SELECT nom_classe 
        FROM classes 
        WHERE id_classe = ?
    ");
    $stmtClasse->bind_param("i", $id_classe);
    $stmtClasse->execute();
    $nomClasse = $stmtClasse->get_result()->fetch_assoc()['nom_classe'] ?? null;

    $premier  = calculerResultat($connect, $id_classe, 'candidat_1er_id');
    $deuxieme = calculerResultat($connect, $id_classe, 'candidat_2e_id');
}
?>



<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Résultats — Administration</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
</head>
<body>
  <!-- NAVBAR -->
  <nav class="navbar navbar-expand-lg navbar-light bg-white shadow-sm sticky-top">
    <div class="container">
      <a class="navbar-brand fw-bold text-success" href="acceuil.php"><?= htmlspecialchars($nom_systeme); ?></a>
      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navMenu">
        <span class="navbar-toggler-icon"></span>
      </button>
      <div class="collapse navbar-collapse" id="navMenu">
        <ul class="navbar-nav ms-auto mb-2 mb-lg-0">
          <li class="nav-item"><a class="nav-link" href="acceuil.php">Accueil</a></li>
          <li class="nav-item"><a class="nav-link" href="etudiant.php">Étudiants</a></li>
          <li class="nav-item"><a class="nav-link" href="candidature.php">Candidatures</a></li>
          <li class="nav-item"><a class="nav-link active fw-bold text-success" href="resultat.php">Résultats</a></li>
          <li class="nav-item"><a class="nav-link" href="parametre.php">Paramètres</a></li>
          <li class="nav-item"><a class="nav-link text-danger fw-bold" href="logout.php"><i class="bi bi-box-arrow-right me-1"></i> Déconnexion</a></li>
        </ul>
      </div>
    </div>
  </nav>

  <header class="bg-success text-white text-center py-5 mb-4">
    <div class="container">
      <h1 class="fw-bold text-uppercase mb-2"><?= htmlspecialchars($nom_systeme); ?></h1>
      <p class="lead mb-0">Espace Administrateur — Résultats des élections</p>
    </div>
</header>

<main class="container my-5">
    <h3 class="text-center mb-4">Résultats par classe</h3>

    <!-- Sélecteur de classe -->
    <form method="GET" id="classeForm" class="text-center mb-4">
        <label for="classeSelect" class="form-label fw-bold">Choisir une classe :</label>
        <select name="classe" id="classeSelect"
                class="form-select w-50 mx-auto"
                onchange="this.form.submit()">
            <option value="">-- Sélectionner une classe --</option>
            <?php while ($cl = $classesResult->fetch_assoc()): ?>
                <option value="<?= $cl['id_classe']; ?>"
                    <?= (isset($_GET['classe']) && $_GET['classe'] == $cl['id_classe']) ? 'selected' : ''; ?>>
                    <?= htmlspecialchars($cl['nom_classe']); ?>
                </option>
            <?php endwhile; ?>
        </select>
    </form>

    <!-- ZONE RAFRAÎCHIE PAR AJAX -->
    <div id="resultatsClasse" class="mt-4">

        <?php if (empty($_GET['classe'])): ?>

            <p class="text-center text-muted">
                Veuillez sélectionner une classe pour voir les résultats.
            </p>

        <?php else: ?>

            <div class="card shadow-sm p-4">
                <h4 class="text-center text-success fw-bold mb-4">
                    Résultats de la classe <?= htmlspecialchars($nomClasse); ?>
                </h4>

                <div class="row text-center">

                    <!-- 1er Responsable -->
                    <div class="col-md-6 mb-3">
                        <div class="border rounded p-3 bg-light">
                            <h5 class="text-success">
                                <i class="bi bi-trophy-fill me-2"></i>1er Responsable
                            </h5>

                            <?php if ($premier['etat'] === 'nul'): ?>

                            <p class="text-muted fw-bold">Aucun vote enregistré</p>

                            <?php elseif ($premier['etat'] === 'egalite'): ?>

                            <p class="text-warning fw-bold">⚠️ Égalité (<?= $premier['votes']; ?> votes)</p>
                            <ul class="list-group mt-2">
                                <?php foreach ($premier['candidats'] as $c): ?>
                                    <li class="list-group-item d-flex justify-content-between">
                                        <span><?= htmlspecialchars($c['nom']); ?></span>
                                        <span class="fw-bold"><?= $c['votes']; ?> votes</span>
                                    </li>
                                <?php endforeach; ?>
                            </ul>

                            <?php elseif ($premier['etat'] === 'gagnant'): ?>

                            <p class="fw-bold text-success"><?= htmlspecialchars($premier['nom']); ?></p>
                            <p class="text-muted"><?= $premier['votes']; ?> votes</p>

                            <?php endif; ?>

                        </div>
                    </div>

                    <!-- 2e Responsable -->
                    <div class="col-md-6 mb-3">
                        <div class="border rounded p-3 bg-light">
                            <h5 class="text-primary">
                                <i class="bi bi-award-fill me-2"></i>2e Responsable
                            </h5>

                            <?php if ($deuxieme['etat'] === 'nul'): ?>

                            <p class="text-muted fw-bold">Aucun vote enregistré</p>

                            <?php elseif ($deuxieme['etat'] === 'egalite'): ?>

                            <p class="text-warning fw-bold">⚠️ Égalité (<?= $deuxieme['votes']; ?> votes)</p>
                            <ul class="list-group mt-2">
                                <?php foreach ($deuxieme['candidats'] as $c): ?>
                                    <li class="list-group-item d-flex justify-content-between">
                                        <span><?= htmlspecialchars($c['nom']); ?></span>
                                        <span class="fw-bold"><?= $c['votes']; ?> votes</span>
                                    </li>
                                <?php endforeach; ?>
                            </ul>

                            <?php elseif ($deuxieme['etat'] === 'gagnant'): ?>

                            <p class="fw-bold text-success"><?= htmlspecialchars($deuxieme['nom']); ?></p>
                            <p class="text-muted"><?= $deuxieme['votes']; ?> votes</p>

                            <?php endif; ?>


                        </div>
                    </div>

                </div>
            </div>

        <?php endif; ?>

    </div>
</main>

  <footer class="bg-dark text-white text-center py-4 mt-5">
    <p class="mb-0">© 2025 <?= htmlspecialchars($nom_systeme); ?> — Administration</p>
  </footer>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

  <script>
    /*
    const selectClasse = document.getElementById('classeSelect');

    if (selectClasse && selectClasse.value) {
        const classeId = selectClasse.value;

        function rafraichirResultats() {
            fetch('ajax_resultats.php?classe=' + classeId)
                .then(response => response.text())
                .then(html => {
                    document.getElementById('resultatsClasse').innerHTML = html;
                })
                .catch(err => console.error('Erreur AJAX :', err));
        }

        // Rafraîchissement toutes les 5 secondes
        setInterval(rafraichirResultats, 5000);
    }
        */
  </script>

</body>
</html>
