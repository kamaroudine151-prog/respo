<?php 
//include_once("connexion.php");
include("config_systeme.php");
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inscription Étudiant - <?= htmlspecialchars($nom_systeme); ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<?php session_start(); ?>
<?php if (!empty($_SESSION['error'])): ?>
    <div class="alert alert-danger text-center"><?php echo $_SESSION['error']; unset($_SESSION['error']); ?></div>
<?php endif; ?>
<?php if (!empty($_SESSION['success'])): ?>
    <div class="alert alert-success text-center"><?php echo $_SESSION['success']; unset($_SESSION['success']); ?></div>
<?php endif; ?>

<header>
    <div class="container-fluid bg-success text-center text-white pt-6 text-uppercase" style="height: 150px;">             
        <h1 class="display-2 fw-bolder lh-lg"><?= htmlspecialchars($nom_systeme); ?></h1>
    </div>
</header>

<section class="container-fluid bg-light pt-3">
    <form action="register_user.php" method="POST">
        <h2 class="text-center mt-auto fw-bolder pt-3">Inscription</h2>

        <div class="mb-3">
            <label class="form-label" for="nom">Nom</label>
            <input class="form-control" type="text" id="nom" name="nom" required>
        </div>

        <div class="mb-3">
            <label class="form-label" for="prenom">Prénom</label>
            <input class="form-control" type="text" id="prenom" name="prenom" required>
        </div>

        <div class="mb-3">
            <label class="form-label" for="email">Email</label>
            <input class="form-control" type="email" id="email" name="email" required>
        </div>

        <!-- Ici plus de champ de sélection de classe -->

        <div class="mb-3">
            <button type="submit" name="submit" class="btn btn-outline-primary btn-lg d-grid col-6 mx-auto">
                Valider
            </button>
        </div>
    </form>
</section>

<footer style="padding: 40px 0; font-size: 0.9rem;">
    <div class="container-fluid bg-dark text-center text-white p-4 pb-6">
        <p class="h4">Après inscription, choisissez votre classe pour pouvoir voter en ligne.</p>
    </div>
</footer>
</body>
</html>
