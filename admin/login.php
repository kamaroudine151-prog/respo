<?php include("config_systeme.php"); ?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0, shrink-to-fit=no">
  <title>Connexion Administrateur - <?= htmlspecialchars($nom_systeme); ?></title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body {
      background-color: #f8f9fa;
    }
    .card {
      border-radius: 1rem;
    }
    input.form-control {
      font-size: 1rem;
      padding: 0.75rem;
    }
    button.btn {
      font-size: 1.1rem;
      padding: 0.75rem;
    }
    @media (max-width: 576px) {
      h3.text-success {
        font-size: 1.5rem;
      }
      .card {
        padding: 1rem;
      }
      .container {
        padding: 0 1rem;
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
    <div class="card shadow p-4">
      <h3 class="text-center text-success mb-4 fw-bold">Connexion Administrateur</h3>

      <form id="adminLoginForm" method="post" action="login_admin.php">
        <div class="mb-3">
          <label for="email" class="form-label">Adresse e-mail</label>
          <input name="email" type="email" id="email" class="form-control" placeholder="admin@exemple.com" required>
        </div>

        <div class="mb-3">
          <label for="password" class="form-label">Mot de passe</label>
          <input name="passw" type="password" id="password" class="form-control" placeholder="••••••••" required>
        </div>

        <div class="d-grid mt-4">
          <button type="submit" class="btn btn-success btn-lg">Se connecter</button>
        </div>
      </form>

       
    </div>
  </div>
</div>

</body>
</html>
