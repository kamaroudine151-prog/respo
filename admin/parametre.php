<?php
    
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}
    session_regenerate_id(true);  

    //include_once("connexion.php");
    include("config_systeme.php");
    include("traitement.php");

    // ------------------------ CLASSES ------------------------
    if (isset($_POST['ajouter_classe'])) {
        $nom_classe = trim($_POST['nom_classe']);
        if (!empty($nom_classe)) {
            $stmt = $connect->prepare("INSERT INTO classes (nom_classe) VALUES (?)");
            $stmt->bind_param("s", $nom_classe);
            if ($stmt->execute()) {
                $_SESSION['success'] = "Classe ajoutée avec succès ✅";
            } else {
                $_SESSION['error'] = "Erreur lors de l'ajout ❌";
            }
        } else {
            $_SESSION['error'] = "Le nom de la classe ne peut pas être vide.";
        }
        header("Location: parametre.php#classes");
        exit;
    }

    if (isset($_GET['supprimer_classe'])) {
        $id = intval($_GET['supprimer_classe']);
        $connect->query("DELETE FROM classes WHERE id_classe = $id");
        $_SESSION['success'] = "Classe supprimée 🗑️";
        header("Location: parametre.php#classes");
        exit;
    }

    // ------------------------ PARAMÈTRES DE VOTE ------------------------
    if (isset($_POST['save_vote_param'])) {
        $id_classe   = intval($_POST['id_classe']);
        $debut_vote  = $_POST['debut_vote'];
        $fin_vote    = $_POST['fin_vote'];
        $statut      = isset($_POST['actif']) ? 'en_cours' : 'inactif'; // On utilise le champ statut
    
        // Vérifie si un paramètre existe déjà pour cette classe
        $check = $connect->query("SELECT 1 FROM parametres_vote WHERE id_classe = $id_classe LIMIT 1");
    
        if ($check->num_rows > 0) {
            // Update
            $stmt = $connect->prepare("UPDATE parametres_vote SET debut_vote = ?, fin_vote = ?, statut = ?, updated_at = NOW() WHERE id_classe = ?");
            $stmt->bind_param("sssi", $debut_vote, $fin_vote, $statut, $id_classe);
        } else {
            // Insert
            $stmt = $connect->prepare("INSERT INTO parametres_vote (id_classe, debut_vote, fin_vote, statut, created_at, updated_at) VALUES (?, ?, ?, ?, NOW(), NOW())");
            $stmt->bind_param("isss", $id_classe, $debut_vote, $fin_vote, $statut);
        }
    
        if ($stmt->execute()) {
            $_SESSION['success'] = "Paramètres de vote enregistrés ✅";
        } else {
            $_SESSION['error'] = "Erreur lors de l’enregistrement ❌ : " . $stmt->error;
        }
    
        header("Location: parametre.php#general");
        exit;
    }

    // ------------------------ ADMINS ------------------------
    if (isset($_POST['ajouter_admin'])) {
        $nom = trim($_POST['nom']);
        $prenom = trim($_POST['prenom']);
        $email = trim($_POST['email']);
        $mot_de_passe = trim($_POST['mot_de_passe']);

        if (!empty($nom) && !empty($prenom) && !empty($email) && !empty($mot_de_passe)) {
            $hashed = password_hash($mot_de_passe, PASSWORD_DEFAULT);
            $stmt = $connect->prepare("INSERT INTO admins (nom, prenom, email, mot_de_passe) VALUES (?, ?, ?, ?)");
            $stmt->bind_param("ssss", $nom, $prenom, $email, $hashed);

            if ($stmt->execute()) {
                $_SESSION['success'] = "Administrateur ajouté ✅";
            } else {
                $_SESSION['error'] = "Erreur lors de l’ajout ❌";
            }
        } else {
            $_SESSION['error'] = "Tous les champs sont obligatoires.";
        }
        header("Location: parametre.php#comptes");
        exit;
    }

    if (isset($_GET['supprimer_admin'])) {
        $id_admin = intval($_GET['supprimer_admin']);
        $connect->query("DELETE FROM admins WHERE id_admin = $id_admin");
        $_SESSION['success'] = "Administrateur supprimé 🗑️";
        header("Location: parametre.php#comptes");
        exit;
    }

    // ------------------------ RÉCUPÉRATION ------------------------
    $classes = $connect->query("SELECT * FROM classes ORDER BY nom_classe ASC");
    $admins = $connect->query("SELECT * FROM admins ORDER BY nom ASC");
    $params_vote = $connect->query("SELECT p.*, c.nom_classe 
        FROM parametres_vote p 
        JOIN classes c ON p.id_classe = c.id_classe
        ORDER BY p.debut_vote ASC
    ");
?>

<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Paramètres - Administration</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

    <!-- NAVIGATION -->
    <nav class="navbar navbar-expand-lg navbar-light bg-white shadow-sm sticky-top">
        <div class="container">
            <a class="navbar-brand fw-bold text-success" href="acceuil.php"><?= htmlspecialchars($nom_systeme); ?></a>
            <div class="collapse navbar-collapse">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item"><a class="nav-link" href="acceuil.php">Accueil</a></li>
                    <li class="nav-item"><a class="nav-link" href="etudiant.php">Étudiants</a></li>
                    <li class="nav-item"><a class="nav-link" href="candidature.php">Candidatures</a></li>
                    <li class="nav-item"><a class="nav-link" href="resultat.php">Résultats</a></li>
                    <li class="nav-item"><a class="nav-link active fw-bold text-success" href="parametre.php">Paramètres</a></li>
                    <li class="nav-item"><a class="nav-link text-danger fw-bold" href="logout.php">Déconnexion</a></li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- HEADER -->
    <header class="bg-success text-white text-center py-5 mb-4">
        <h1 class="fw-bolder"><?= htmlspecialchars($nom_systeme); ?></h1>
        <p class="h5">Espace Administrateur - Paramètres</p>
    </header>

    <!-- MESSAGES -->
    <div class="container">
    <?php if (!empty($_SESSION['success'])): ?>
    <div class="alert alert-success"><?= $_SESSION['success']; unset($_SESSION['success']); ?></div>
    <?php endif; ?>
    <?php if (!empty($_SESSION['error'])): ?>
    <div class="alert alert-danger"><?= $_SESSION['error']; unset($_SESSION['error']); ?></div>
    <?php endif; ?>
    </div>

    <section class="container my-4">
    <ul class="nav nav-tabs" id="paramTabs">
        <li class="nav-item"><button class="nav-link active" data-bs-toggle="tab" data-bs-target="#classes">Classes</button></li>
        <li class="nav-item"><button class="nav-link" data-bs-toggle="tab" data-bs-target="#general">Général</button></li>
        <li class="nav-item"><button class="nav-link" data-bs-toggle="tab" data-bs-target="#comptes">Comptes Admin</button></li>
        <li class="nav-item"><button class="nav-link" data-bs-toggle="tab" data-bs-target="#autres">Autres</button></li>
    </ul>

    <div class="tab-content p-4 border border-top-0 bg-light">

   <!-- CLASSES -->
        <div class="tab-pane fade show active" id="classes">
            <h4>🏫 Gestion des classes</h4>

            <!-- Formulaire ajout -->
            <form class="row g-3 mt-3" method="POST">
                <div class="col-md-6">
                    <input type="text"
                        name="nom_classe"
                        class="form-control"
                        placeholder="Ex : L1 IRT G3"
                        required>
                </div>
                <div class="col-md-6 d-flex align-items-end">
                    <button name="ajouter_classe" class="btn btn-primary w-100">
                        Ajouter la classe
                    </button>
                </div>
            </form>

            <hr>

            <h5>Liste des classes existantes</h5>

            <ul class="list-group mt-2">
            <?php if ($classes->num_rows > 0): ?>
                <?php while ($c = $classes->fetch_assoc()): ?>

                    <li class="list-group-item d-flex justify-content-between align-items-center">
                        <?= htmlspecialchars($c['nom_classe']); ?>

                        <div>
                            <!-- Bouton Modifier -->
                            <button class="btn btn-sm btn-outline-warning me-1"
                                    data-bs-toggle="modal"
                                    data-bs-target="#editClasse<?= $c['id_classe']; ?>">
                                Modifier
                            </button>

                            <!-- Bouton Supprimer -->
                            <a href="?supprimer_classe=<?= $c['id_classe']; ?>"
                            class="btn btn-sm btn-outline-danger"
                            onclick="return confirm('Supprimer cette classe ?')">
                                Supprimer
                            </a>
                        </div>
                    </li>

                    <!-- MODAL MODIFICATION -->
                    <div class="modal fade"
                        id="editClasse<?= $c['id_classe']; ?>"
                        tabindex="-1"
                        aria-hidden="true">
                        <div class="modal-dialog modal-dialog-centered">
                            <form method="POST" class="modal-content">

                                <div class="modal-header">
                                    <h5 class="modal-title">Modifier la classe</h5>
                                    <button type="button"
                                            class="btn-close"
                                            data-bs-dismiss="modal"></button>
                                </div>

                                <div class="modal-body">
                                    <input type="hidden"
                                        name="id_classe"
                                        value="<?= $c['id_classe']; ?>">

                                    <input type="text"
                                        name="nom_classe"
                                        class="form-control"
                                        value="<?= htmlspecialchars($c['nom_classe']); ?>"
                                        required>
                                </div>

                                <div class="modal-footer">
                                    <button name="modifier_classe"
                                            class="btn btn-warning w-100">
                                        Enregistrer les modifications
                                    </button>
                                </div>

                            </form>
                        </div>
                    </div>

                <?php endwhile; ?>
            <?php else: ?>
                <li class="list-group-item text-center text-muted">
                    Aucune classe enregistrée
                </li>
            <?php endif; ?>
            </ul>
        </div>


    <!-- PARAMÈTRES GÉNÉRAUX -->
    <div class="tab-pane fade" id="general">
        <h4>⚙️ Paramètres généraux du vote</h4>
        <form class="mt-3" method="POST">
            <div class="mb-3">
                <label class="form-label fw-bold">Classe concernée :</label>
                <select name="id_classe" class="form-select w-50" required>
                    <option value="">-- Choisir une classe --</option>
                    <?php $classes->data_seek(0); while ($cl = $classes->fetch_assoc()): ?>
                        <option value="<?= $cl['id_classe']; ?>"><?= htmlspecialchars($cl['nom_classe']); ?></option>
                    <?php endwhile; ?>
                </select>
            </div>
            <div class="mb-3">
                <label class="form-label fw-bold">Date et heure de début :</label>
                <input type="datetime-local" name="debut_vote" class="form-control w-50" required>
            </div>
            <div class="mb-3">
                <label class="form-label fw-bold">Date et heure de fin :</label>
                <input type="datetime-local" name="fin_vote" class="form-control w-50" required>
            </div>
            <div class="form-check form-switch mb-3">
                <input class="form-check-input" type="checkbox" name="actif" id="activerVote">
                <label class="form-check-label" for="activerVote">Activer le vote pour cette classe</label>
            </div>
            <button name="save_vote_param" class="btn btn-success">Enregistrer</button>
        </form>

        <hr>
        <h5>📋 Paramètres enregistrés</h5>
        <table class="table table-striped mt-2">
            <thead class="table-dark">
                <tr>
                    <th>Classe</th>
                    <th>Début du vote</th>
                    <th>Fin du vote</th>
                    <th>Statut</th>
                </tr>
            </thead>
            <tbody>
                <?php if ($params_vote->num_rows > 0): ?>
                    <?php while ($p = $params_vote->fetch_assoc()): ?>
                        <tr>
                            <td><?= htmlspecialchars($p['nom_classe']); ?></td>
                            <td><?= date('d/m/Y H:i', strtotime($p['debut_vote'])); ?></td>
                            <td><?= date('d/m/Y H:i', strtotime($p['fin_vote'])); ?></td>
                            <td>
                                <?php $now = new DateTime();
                                    $debut = new DateTime($p['debut_vote']);
                                    $fin   = new DateTime($p['fin_vote']);

                                    if ($now < $debut) {
                                        $statutAffiche = '<span class="badge bg-warning">À venir</span>';
                                    } elseif ($now >= $debut && $now <= $fin) {
                                        $statutAffiche = '<span class="badge bg-success">Ouvert</span>';
                                    } else {
                                        $statutAffiche = '<span class="badge bg-danger">Fermé</span>';
                                    }
                                    echo $statutAffiche;
                                ?>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                <?php else: ?>
                    <tr><td colspan="4" class="text-center text-muted">Aucun paramètre défini</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

    <!-- COMPTES ADMIN -->
    <div class="tab-pane fade" id="comptes">
        <h4>👩‍💼 Gestion des comptes administrateurs</h4>
        
        
        <h5>Liste des administrateurs</h5>
        <ul class="list-group mt-2">
            <?php if ($admins->num_rows > 0): ?>
                <?php while ($a = $admins->fetch_assoc()): ?>
                    <li class="list-group-item d-flex justify-content-between align-items-center">
                        <?= htmlspecialchars($a['nom'] . " " . $a['prenom']); ?> — <strong><?= htmlspecialchars($a['email']); ?></strong>
                        <a href="?supprimer_admin=<?= $a['id_admin']; ?>" class="btn btn-sm btn-outline-danger"
                        onclick="return confirm('Supprimer cet administrateur ?')">Supprimer</a>
                    </li>
                <?php endwhile; ?>
            <?php else: ?>
                <li class="list-group-item text-center text-muted">Aucun administrateur enregistré</li>
            <?php endif; ?>
        </ul>
    </div>

    <!-- AUTRES -->
    <div class="tab-pane fade" id="autres">
        <h4>🧠 Autres paramètres</h4>
        <?php
            // Récupérer le nom actuel du système depuis la BDD
            $result = $connect->query("SELECT nom_systeme FROM parametres_systeme LIMIT 1");
            if ($result && $row = $result->fetch_assoc()) {
                $nom_systeme_actuel = $row['nom_systeme'];
            } else {
                $nom_systeme_actuel = '<?= htmlspecialchars($nom_systeme); ?>'; // Valeur par défaut si la table est vide
            }

            // Enregistrer le nouveau nom si le formulaire est soumis
            if (isset($_POST['save_nom_systeme'])) {
                $nouveau_nom = trim($_POST['nom_systeme']);
                if (!empty($nouveau_nom)) {
                    $stmt = $connect->prepare("UPDATE parametres_systeme SET nom_systeme = ? WHERE id = 1");
                    $stmt->bind_param("s", $nouveau_nom);
                    $stmt->execute();
                    $nom_systeme_actuel = $nouveau_nom; // Met à jour la variable immédiatement
                    $message = "✅ Nom du système mis à jour avec succès.";
                }
            }
            ?>

        <form method="POST" class="mt-3">
            <div class="mb-3">
                <label class="form-label fw-bold">Nom du système :</label>
                <input type="text" name="nom_systeme" class="form-control w-50"
                    value="<?= htmlspecialchars($nom_systeme_actuel); ?>">
            </div>
            <button type="submit" name="save_nom_systeme" class="btn btn-primary">Enregistrer les changements</button>
        </form>
    </div>


    </div>
    </section>

    <footer class="bg-dark text-white text-center py-4 mt-5">
        <p class="mb-0">© 2025 <?= htmlspecialchars($nom_systeme); ?> — Administration</p>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    </body>
    </html>
