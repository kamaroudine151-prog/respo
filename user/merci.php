<?php include("config_systeme.php"); ?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Merci</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="style.css">
</head>

<body class="text-center">
  <header class="text-center">
    <h1><?= htmlspecialchars($nom_systeme); ?></h1>
    <p class="lead">Plateforme de vote universitaire</p>
  </header>

  <main>
    <div class="content-box">
      <h2>🙏 Merci d’avoir voté !</h2>
      <p class="mt-3 fs-5">
        Votre participation a bien été enregistrée.<br>
        Les résultats officiels seront programmés et publiés demain.
      </p>

      <div class="mt-5">
        <a href="resultat.php" class="btn btn-success btn-lg px-4">Voir les résultats</a>
        <br><br>
        <a href="acceuil.php" class="btn btn-outline-success px-4 mt-3">Retour à l’accueil</a>
      </div>
    </div>
  </main>


  <footer class="bg-dark text-white text-center py-4 mt-5">
    <p class="mb-0">© 2025 <?= htmlspecialchars($nom_systeme); ?> — Tous droits réservés</p>
  </footer>
</body>
</html>
