<?php include("config_systeme.php"); ?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0, shrink-to-fit=no">
  <title>Inscription Administrateur - <?= htmlspecialchars($nom_systeme ?? 'Sɔ́mí Sɔ́mí'); ?></title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body {
      background: linear-gradient(135deg, #a8edea, #fed6e3);
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    }
    .card {
      border-radius: 1.5rem;
      padding: 2rem;
      box-shadow: 0 10px 25px rgba(0,0,0,0.15);
      background-color: #ffffffcc; /* semi-transparent */
      backdrop-filter: blur(10px);
    }
    input.form-control {
      font-size: 1rem;
      padding: 0.85rem 1rem;
      border-radius: 0.8rem;
    }
    label.form-label {
      font-weight: 600;
    }
    button.btn {
      font-size: 1.1rem;
      padding: 0.85rem;
      border-radius: 0.8rem;
      transition: transform 0.2s ease, box-shadow 0.2s ease;
    }
    button.btn:hover {
      transform: translateY(-2px);
      box-shadow: 0 6px 12px rgba(0,0,0,0.2);
    }
    h3.text-success {
      font-weight: 700;
      font-size: 1.8rem;
    }
    .logo {
      width: 60px;
      height: 60px;
      margin-bottom: 1rem;
    }
    @media (max-width: 576px) {
      .card {
        padding: 1.5rem;
      }
      h3.text-success {
        font-size: 1.5rem;
      }
    }
  </style>
</head>
<body>

<?php session_start(); ?>
<?php if (!empty($_SESSION['error'])): ?>
  <div class="alert alert-danger text-center m-3">
    <?= $_SESSION['error']; unset($_SESSION['error']); ?>
  </div>
<?php endif; ?>
<?php if (!empty($_SESSION['success'])): ?>
  <div class="alert alert-success text-center m-3">
    <?= $_SESSION['success']; unset($_SESSION['success']); ?>
  </div>
<?php endif; ?>

<div class="container d-flex justify-content-center align-items-center min-vh-100">
  <div class="col-12 col-sm-10 col-md-8 col-lg-6">
    <div class="card text-center">

      <!-- Logo / icône -->
      <h1><?= htmlspecialchars($nom_systeme); ?></h1>

      <h3 class="text-success mb-2">Inscription Administrateur</h3>
      <p class="text-muted mb-4">Créez votre compte pour gérer le système efficacement</p>

      <form method="POST" action="register_admin.php" class="text-start">
        <div class="mb-3">
          <label for="nom" class="form-label">Nom</label>
          <input name="nom" type="text" id="nom" class="form-control" placeholder="Votre nom" required>
        </div>

        <div class="mb-3">
          <label for="prenom" class="form-label">Prénom</label>
          <input name="prenom" type="text" id="prenom" class="form-control" placeholder="Votre prénom" required>
        </div>

        <div class="mb-3">
          <label for="email" class="form-label">Adresse e-mail</label>
          <input name="email" type="email" id="email" class="form-control" placeholder="exemple@mail.com" required>
        </div>

        <div class="mb-3">
          <label for="password" class="form-label">Mot de passe</label>
          <input name="password" type="password" id="password" class="form-control" placeholder="6 caractères minimum" required>
        </div>

        <div class="mb-3">
          <label for="confirm_password" class="form-label">Confirmez le mot de passe</label>
          <input name="confirm_password" type="password" id="confirm_password" class="form-control" placeholder="Répétez le mot de passe" required>
        </div>

        <div class="d-grid mb-3">
          <button name="submit" type="submit" class="btn btn-success btn-lg">Créer mon compte</button>
        </div>
      </form>

       
    </div>
  </div>
</div>

</body>
</html>
