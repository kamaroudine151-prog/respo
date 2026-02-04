<?php
session_start();
session_regenerate_id(true);
include("config_systeme.php");


$nom_systeme = $connect->query(
    "SELECT nom_systeme FROM parametres_systeme LIMIT 1"
)->fetch_assoc()['nom_systeme'] ?? 'Sɔ́mí Sɔ́mí';

 
$classes = $connect->query("SELECT * FROM classes ORDER BY nom_classe ASC");


$etudiants = [];

if (!empty($_GET['classe'])) {
    $id_classe = (int) $_GET['classe'];

    $sql = "SELECT 
            e.id_etudiant,
            e.nom,
            e.prenom,
            c.poste,
            v.candidat_1er_id,
            v.candidat_2e_id,
            r1.nom AS nom_vote1,
            r1.prenom AS prenom_vote1,
            r2.nom AS nom_vote2,
            r2.prenom AS prenom_vote2
        FROM etudiants e
        LEFT JOIN candidatures c ON e.id_etudiant = c.etudiant_id
        LEFT JOIN vote v ON e.id_etudiant = v.votant_id
        LEFT JOIN candidatures cv1 ON v.candidat_1er_id = cv1.id_candidature
        LEFT JOIN etudiants r1 ON cv1.etudiant_id = r1.id_etudiant
        LEFT JOIN candidatures cv2 ON v.candidat_2e_id = cv2.id_candidature
        LEFT JOIN etudiants r2 ON cv2.etudiant_id = r2.id_etudiant
        WHERE e.classe_id = ?
        ORDER BY e.nom ASC
    ";

    $stmt = $connect->prepare($sql);
    $stmt->bind_param("i", $id_classe);
    $stmt->execute();
    $res = $stmt->get_result();

    while ($row = $res->fetch_assoc()) {
        $id = $row['id_etudiant'];

        if (!isset($etudiants[$id])) {
            $etudiants[$id] = [
                'nom' => $row['nom'].' '.$row['prenom'],
                'statut' => 'Étudiant',
                'poste1' => '—',
                'poste2' => '—',
                'vote1' => '—',
                'vote2' => '—'
            ];
        }

        // Statut + postes
        if (!empty($row['poste'])) {
            $etudiants[$id]['statut'] = 'Candidat';

            if ($row['poste'] === '1er') {
                $etudiants[$id]['poste1'] = '1er Responsable';
            }
            if ($row['poste'] === '2e') {
                $etudiants[$id]['poste2'] = '2e Responsable';
            }
        }

        // Votes
        if (!empty($row['nom_vote1'])) {
            $etudiants[$id]['vote1'] =
                $row['nom_vote1'].' '.$row['prenom_vote1'];
        }

        if (!empty($row['nom_vote2'])) {
            $etudiants[$id]['vote2'] =
                $row['nom_vote2'].' '.$row['prenom_vote2'];
        }
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Candidatures & Votes — Administration</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>

<nav class="navbar navbar-expand-lg navbar-light bg-white shadow-sm sticky-top">
    <div class="container">
        <a class="navbar-brand fw-bold text-success" href="acceuil.php">
            <?= htmlspecialchars($nom_systeme) ?>
        </a>

        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#menu">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="menu">
            <ul class="navbar-nav ms-auto">
                <li class="nav-item"><a class="nav-link" href="acceuil.php">Accueil</a></li>
                <li class="nav-item"><a class="nav-link" href="etudiant.php">Étudiants</a></li>
                <li class="nav-item"><a class="nav-link active fw-bold text-success" href="candidature.php">Candidatures</a></li>
                <li class="nav-item"><a class="nav-link" href="resultat.php">Résultats</a></li>
                <li class="nav-item"><a class="nav-link" href="parametre.php">Paramètres</a></li>
                <li class="nav-item"><a class="nav-link text-danger fw-bold" href="logout.php">Déconnexion</a></li>
            </ul>
        </div>
    </div>
</nav>

 
<header class="bg-success text-white text-center py-5 mb-4">
    <h1 class="fw-bold"><?= htmlspecialchars($nom_systeme) ?></h1>
    <p class="lead">Gestion des candidatures et des votes</p>
</header>

 
<section class="container mb-5">
    <h3 class="text-center mb-4">Candidatures et votes par classe</h3>

    <!-- Sélecteur classe -->
    <form class="text-center mb-4">
        <label class="fw-bold mb-2">Choisir une classe</label>
        <select class="form-select w-50 mx-auto"
                onchange="location.href='candidature.php?classe='+this.value">
            <option value="">-- Sélectionner une classe --</option>
            <?php while($c = $classes->fetch_assoc()): ?>
                <option value="<?= $c['id_classe'] ?>"
                    <?= (!empty($id_classe) && $id_classe == $c['id_classe']) ? 'selected' : '' ?>>
                    <?= htmlspecialchars($c['nom_classe']) ?>
                </option>
            <?php endwhile; ?>
        </select>
    </form>

    <!-- Tableau -->
    <?php if (empty($_GET['classe'])): ?>
        <p class="text-center text-muted">Veuillez sélectionner une classe.</p>

    <?php elseif (empty($etudiants)): ?>
        <p class="text-center text-danger">Aucun étudiant trouvé.</p>

    <?php else: ?>
        <div class="table-responsive">
            <table class="table table-bordered table-striped align-middle text-center">
                <thead class="table-dark">
                    <tr>
                        <th>#</th>
                        <th>Nom & Prénom</th>
                        <th>Statut</th>
                        <th>Poste 1</th>
                        <th>Poste 2</th>
                        <th>Vote 1er Responsable</th>
                        <th>Vote 2e Responsable</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $i = 1; foreach ($etudiants as $e): ?>
                        <tr>
                            <td><?= $i++ ?></td>
                            <td><?= htmlspecialchars($e['nom']) ?></td>
                            <td class="<?= $e['statut'] === 'Candidat' ? 'text-success fw-bold' : '' ?>">
                                <?= $e['statut'] ?>
                            </td>
                            <td><?= $e['poste1'] ?></td>
                            <td><?= $e['poste2'] ?></td>
                            <td><?= $e['vote1'] ?></td>
                            <td><?= $e['vote2'] ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</section>

 
<footer class="bg-dark text-white text-center py-4">
    © 2025 <?= htmlspecialchars($nom_systeme) ?> — Administration
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
