<?php
session_start();
$page = 'resultat';

include_once("connexion.php");
include("config_systeme.php");

date_default_timezone_set('Africa/Porto-Novo');

// ============================
// 1. Sécurité : étudiant connecté
// ============================
if (!isset($_SESSION['id_etudiant'])) {
    header("Location: index.php");
    exit;
}

if (!isset($_SESSION['id_classe']) || empty($_SESSION['id_classe'])) {
    header("Location: accueil_general.php");
    exit;
}

$id_classe = (int) $_SESSION['id_classe'];

// ============================
// 2. Nom de la classe
// ============================
$stmtClasse = $connect->prepare(
    "SELECT nom_classe FROM classes WHERE id_classe = ?"
);
$stmtClasse->bind_param("i", $id_classe);
$stmtClasse->execute();
$nomClasse = $stmtClasse->get_result()->fetch_assoc()['nom_classe'] ?? '';

// ============================
// 3. Paramètres du vote
// ============================
$stmtParam = $connect->prepare(
    "SELECT debut_vote, fin_vote, statut
     FROM parametres_vote
     WHERE id_classe = ?
     ORDER BY id_vote DESC
     LIMIT 1"
);
$stmtParam->bind_param("i", $id_classe);
$stmtParam->execute();
$param = $stmtParam->get_result()->fetch_assoc();

// ============================
// 4. Décider si on affiche les résultats
// ============================
$afficher_resultats = false;
$message = "";

$now = new DateTime();

if (!$param) {
    $message = "L’administrateur n’a pas encore configuré cette élection.";
} else {
    $debut = new DateTime($param['debut_vote']);
    $fin   = new DateTime($param['fin_vote']);

    if ($now < $fin) {
        $message = "Les résultats seront disponibles après le " . $fin->format('d/m/Y H:i');
    } else {
        $afficher_resultats = true;
    }
}

// ============================
// 5. Fonction résultat d’un poste (corrigée)
// ============================
function resultatPoste(mysqli $connect, int $id_classe, string $champ)
{
    $sql = "SELECT v.$champ AS candidat_id, COUNT(*) AS votes
        FROM vote v
        JOIN etudiants votant   ON votant.id_etudiant = v.votant_id
        JOIN etudiants candidat ON candidat.id_etudiant = v.$champ
        WHERE votant.classe_id = ? 
          AND candidat.classe_id = ?
          AND v.$champ IS NOT NULL
          AND v.$champ <> 0
        GROUP BY v.$champ
    ";

    $stmt = $connect->prepare($sql);
    $stmt->bind_param("ii", $id_classe, $id_classe);
    $stmt->execute();
    $rows = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);

    if (empty($rows)) {
        return ['etat' => 'nul'];
    }

    $maxVotes = max(array_column($rows, 'votes'));
    $egalites = array_filter($rows, fn($r) => $r['votes'] == $maxVotes);

    if (count($egalites) > 1) {
        $candidats = [];
        foreach ($egalites as $eg) {
            $stmt2 = $connect->prepare("SELECT prenom, nom FROM etudiants WHERE id_etudiant = ?");
            $stmt2->bind_param("i", $eg['candidat_id']);
            $stmt2->execute();
            $etu = $stmt2->get_result()->fetch_assoc();
            $nom = $etu ? $etu['prenom'].' '.$etu['nom']: 'Inconnu';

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
    $stmt2 = $connect->prepare("SELECT prenom, nom FROM etudiants WHERE id_etudiant = ?");
    $stmt2->bind_param("i", $gagnant['candidat_id']);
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

// ============================
// 6. Scores détaillés pour affichage
// ============================
function scoresPoste(mysqli $connect, int $id_classe, string $champ)
{
    $sql = "SELECT candidat.id_etudiant, candidat.prenom, candidat.nom, COUNT(v.id_vote) AS votes
        FROM vote v
        JOIN etudiants votant   ON votant.id_etudiant = v.votant_id
        JOIN etudiants candidat ON candidat.id_etudiant = v.$champ
        WHERE votant.classe_id = ? 
          AND candidat.classe_id = ?
          AND v.$champ IS NOT NULL
          AND v.$champ <> 0
        GROUP BY v.$champ
        ORDER BY votes DESC
    ";

    $stmt = $connect->prepare($sql);
    $stmt->bind_param("ii", $id_classe, $id_classe);
    $stmt->execute();
    $res = $stmt->get_result();
    return $res ? $res->fetch_all(MYSQLI_ASSOC) : [];
}

// ============================
// 7. Calcul des résultats
// ============================
$premier = $deuxieme = null;
$scoresPremier = $scoresDeuxieme = [];

if ($afficher_resultats) {
    $premier  = resultatPoste($connect, $id_classe, 'candidat_1er_id');
    $deuxieme = resultatPoste($connect, $id_classe, 'candidat_2e_id');

    if ($premier['etat'] !== 'gagnant') {
        $scoresPremier = scoresPoste($connect, $id_classe, 'candidat_1er_id');
    }
    if ($deuxieme['etat'] !== 'gagnant') {
        $scoresDeuxieme = scoresPoste($connect, $id_classe, 'candidat_2e_id');
    }
}
?>



<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Résultats — <?= htmlspecialchars($nomClasse); ?></title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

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

<header class="bg-success text-white text-center py-5">
  <h1 class="fw-bold"><?= htmlspecialchars($nom_systeme); ?></h1>
  <p class="lead">Résultats officiels — <?= htmlspecialchars($nomClasse); ?></p>
</header>

<main class="container my-5">
    <div class="card shadow text-center p-4">
        <h2 class="text-success fw-bold mb-4">Résultats des élections 🎉</h2>

        <?php if ($afficher_resultats): ?>
                        <div class="mb-4">
                            <h4>👑 1er Responsable</h4>

                            <?php if ($premier['etat'] === 'gagnant'): ?>
                                <p class="fw-bold text-success">
                                    <?= htmlspecialchars($premier['nom']); ?> (<?= $premier['votes']; ?> votes)
                                </p>

                            <?php elseif ($premier['etat'] === 'egalite'): ?>
                                <p class="text-warning fw-bold">
                                    Égalité (<?= $premier['votes']; ?> votes chacun)
                                </p>
                                <ul class="list-group mt-2">
                                    <?php foreach ($premier['candidats'] as $c): ?>
                                        <li class="list-group-item d-flex justify-content-between">
                                            <?= htmlspecialchars($c['nom']); ?>
                                            <span class="badge bg-secondary"><?= $c['votes']; ?> votes</span>
                                        </li>
                                    <?php endforeach; ?>
                                </ul>

                            <?php else: ?>
                                <p class="text-danger fw-bold">Aucun vote enregistré</p>
                            <?php endif; ?>
                        </div>

                        <div class="mb-4">
                            <h4 class="mt-4">🎓 2e Responsable</h4>

                            <?php if ($deuxieme['etat'] === 'gagnant'): ?>
                                <p class="fw-bold text-success">
                                    <?= htmlspecialchars($deuxieme['nom']); ?> (<?= $deuxieme['votes']; ?> votes)
                                </p>

                            <?php elseif ($deuxieme['etat'] === 'egalite'): ?>
                                <p class="text-warning fw-bold">
                                    Égalité (<?= $deuxieme['votes']; ?> votes chacun)
                                </p>
                                <ul class="list-group mt-2">
                                    <?php foreach ($deuxieme['candidats'] as $c): ?>
                                        <li class="list-group-item d-flex justify-content-between">
                                            <?= htmlspecialchars($c['nom']); ?>
                                            <span class="badge bg-secondary"><?= $c['votes']; ?> votes</span>
                                        </li>
                                    <?php endforeach; ?>
                                </ul>

                            <?php else: ?>
                                <p class="text-danger fw-bold">Aucun vote enregistré</p>
                            <?php endif; ?>
                        </div>
                    <?php else: ?>
                        <p class="text-center text-muted">
                            <?= htmlspecialchars($message); ?>
                        </p>
                    <?php endif; ?>


            <p class="text-muted fst-italic">
                Résultats validés par la commission électorale.
            </p>
         

        <a href="acceuil.php" class="btn btn-outline-success mt-3">Retour à l’accueil</a>
</div>

</main>

<footer class="bg-dark text-white text-center py-4 mt-5">
  <p class="mb-0">© 2025 <?= htmlspecialchars($nom_systeme); ?> — Tous droits réservés</p>
</footer>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
