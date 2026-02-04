<?php
include("connexion.php");

if (!isset($_GET['id_classe']) || empty($_GET['id_classe'])) {
    echo "<p class='text-center text-danger'>Classe invalide.</p>";
    exit;
}

$idClasse = intval($_GET['id_classe']);

// Récupération des candidats de cette classe
$sql = "SELECT e.nom, e.prenom, c.poste 
        FROM candidatures c 
        JOIN etudiants e ON c.etudiant_id = e.id_etudiant 
        WHERE c.id_classe = ?";
$stmt = $connect->prepare($sql);
$stmt->bind_param("i", $idClasse);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    echo "<p class='text-center text-danger'>Aucun candidat inscrit pour cette classe.</p>";
    exit;
}

echo "<table class='table table-striped table-bordered'>";
echo "<thead class='table-dark'><tr><th>#</th><th>Nom du candidat</th><th>Poste demandé</th></tr></thead><tbody>";

$i = 1;
while ($row = $result->fetch_assoc()) {
    echo "<tr>
            <td>{$i}</td>
            <td>" . htmlspecialchars($row['nom'] . " " . $row['prenom']) . "</td>
            <td>" . htmlspecialchars($row['poste']) . "</td>
          </tr>";
    $i++;
}
echo "</tbody></table>";
