<?php
//include_once('connexion.php');
include_once('config_systeme.php');

$id_classe = (int) ($_GET['classe'] ?? 0);
if (!$id_classe) {
    echo "<p class='text-center text-muted'>Classe non sélectionnée.</p>";
    exit;
}

// Fonction pour calculer les résultats
function calculerResultat(mysqli $connect, int $id_classe, string $champ)
{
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

    if (empty($rows)) {
        return ['etat' => 'nul'];
    }

    $maxVotes = max(array_column($rows, 'votes'));
    $egalites = array_filter($rows, fn($r) => $r['votes'] == $maxVotes);

    // Supprimer les candidats sans id valide
    $egalites = array_filter($egalites, fn($r) => !empty($r['candidat_id']));

    if (empty($egalites)) {
        return ['etat' => 'nul'];
    }

    // ÉGALITÉ
    if (count($egalites) > 1) {
        $candidats = [];
        foreach ($egalites as $eg) {
            $stmt2 = $connect->prepare("SELECT prenom, nom FROM etudiants WHERE id_etudiant = ?");
            $stmt2->bind_param("i", $eg['candidat_id']); // Utiliser le bon id
            $stmt2->execute();
            $etu = $stmt2->get_result()->fetch_assoc();
        
            $nomComplet = $etu ? $etu['prenom'].' '.$etu['nom'] : 'Inconnu';
        
            $candidats[] = [
                'nom'   => $nomComplet,
                'votes' => $eg['votes']
            ];
        }
        
        return [
            'etat'      => 'egalite',
            'votes'     => $maxVotes,
            'candidats' => $candidats
        ];
    }

    // GAGNANT UNIQUE
    $gagnant = array_values($egalites)[0];

    if (empty($gagnant['candidat_id'])) {
        return ['etat' => 'nul'];
    }

    $stmt2 = $connect->prepare("SELECT prenom, nom FROM etudiants WHERE id_etudiant = ?");
    $stmt2->bind_param("i", $gagnant['candidat_id']);

    $stmt2->execute();
    $etu = $stmt2->get_result()->fetch_assoc();

    $nomComplet = $etu ? ($etu['prenom'].' '.$etu['nom']) : 'Inconnu';

    return [
        'etat'  => 'gagnant',
        'nom'   => $nomComplet, // ✔ Correct
        'votes' => $gagnant['votes']
    ];
    
}


$id_classe = (int) ($_GET['classe'] ?? 0);
if (!$id_classe) exit;

$stmtClasse = $connect->prepare("SELECT nom_classe FROM classes WHERE id_classe = ?");
$stmtClasse->bind_param("i", $id_classe);
$stmtClasse->execute();
$nomClasse = $stmtClasse->get_result()->fetch_assoc()['nom_classe'] ?? 'Inconnu';




// Calcul des résultats
$premier = calculerResultat($connect, $id_classe, 'candidat_1er_id');
$deuxieme = calculerResultat($connect, $id_classe, 'candidat_2e_id');

// HTML interne pour AJAX
?>
<div class="card shadow-sm p-4">
    <h4 class="text-center text-success fw-bold mb-4">
        Résultats de la classe <?= htmlspecialchars($nomClasse); ?>
    </h4>

    <div class="row text-center">

        <div class="col-md-6 mb-3">
            <div class="border rounded p-3 bg-light">
                <h5 class="text-success"><i class="bi bi-trophy-fill me-2"></i>1er Responsable</h5>
                <?php if ($premier['etat'] === 'nul'): ?>
                    <p class="text-muted fw-bold">Aucun vote enregistré</p>
                <?php elseif ($premier['etat'] === 'egalite'): ?>
                    <p class="text-warning fw-bold">Égalité (<?= $premier['votes']; ?> votes)</p>
                <?php else: ?>
                    <p class="fw-bold"><?= htmlspecialchars($premier['nom']); ?></p>
                    <p class="text-muted"><?= $premier['votes']; ?> votes</p>
                <?php endif; ?>
            </div>
        </div>

        <div class="col-md-6 mb-3">
            <div class="border rounded p-3 bg-light">
                <h5 class="text-primary"><i class="bi bi-award-fill me-2"></i>2e Responsable</h5>
                <?php if ($deuxieme['etat'] === 'nul'): ?>
                    <p class="text-muted fw-bold">Aucun vote enregistré</p>
                <?php elseif ($deuxieme['etat'] === 'egalite'): ?>
                    <p class="text-warning fw-bold">Égalité (<?= $deuxieme['votes']; ?> votes)</p>
                <?php else: ?>
                    <p class="fw-bold"><?= htmlspecialchars($deuxieme['nom']); ?></p>
                    <p class="text-muted"><?= $deuxieme['votes']; ?> votes</p>
                <?php endif; ?>
            </div>
        </div>

    </div>
</div>
