<?php
  session_start();
  require_once '../bdd/connexion.php';
  require_once '../model/inscription.php';
?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <title>Inscription | Grandour - Gestion de Présence</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
  <style>
    body {
      background: url("https://images.unsplash.com/photo-1508780709619-79562169bc64?auto=format&fit=crop&w=1350&q=80")
                  no-repeat center center/cover;
      font-family: 'Segoe UI', sans-serif;
      display: flex;
      align-items: center;
      justify-content: center;
      height: 100vh;
      margin: 0;
    }

    .register-container {
      background: rgba(255, 255, 255, 0.15);
      backdrop-filter: blur(12px);
      border-radius: 20px;
      box-shadow: 0 8px 40px rgba(0, 0, 0, 0.25);
      padding: 40px 35px;
      width: 100%;
      max-width: 450px;
      color: #fff;
    }

    .register-logo {
      text-align: center;
      font-size: 28px;
      font-weight: bold;
      margin-bottom: 15px;
      color: #00c6ff;
    }

    .register-title {
      text-align: center;
      font-size: 22px;
      font-weight: 600;
      margin-bottom: 25px;
      color: #ffffff;
    }

    .form-group {
      position: relative;
      margin-bottom: 20px;
    }

    .form-group i {
      position: absolute;
      top: 50%;
      left: 12px;
      transform: translateY(-50%);
      color: #00c6ff;
      font-size: 18px;
    }

    .form-control {
      border-radius: 12px;
      padding: 12px 12px 12px 40px;
      background: rgba(255, 255, 255, 0.9);
      font-size: 15px;
    }

    .btn-register {
      width: 100%;
      padding: 12px;
      font-size: 16px;
      font-weight: bold;
      background: linear-gradient(45deg, #0066ff, #00c6ff);
      color: white;
      border: none;
      border-radius: 30px;
      transition: transform 0.3s ease, box-shadow 0.3s ease;
    }

    .btn-register:hover {
      transform: translateY(-2px);
      box-shadow: 0 6px 15px rgba(0, 102, 255, 0.5);
    }

    .login-link {
      display: block;
      text-align: center;
      margin-top: 20px;
      color: #e0e0e0;
      font-weight: 500;
      text-decoration: none;
    }

    .login-link:hover {
      color: #00c6ff;
      text-decoration: underline;
    }

    .error-message {
      color: #ff4d4d;
      text-align: center;
      margin-top: 15px;
      font-weight: bold;
    }
  </style>
</head>
<body>

<div class="register-container">
  <div class="register-logo">
    <i class="bi bi-people-fill"></i> Grandour
  </div>

  <div class="register-title">
    <i class="bi bi-person-plus-fill me-1"></i> Créer un compte utilisateur
  </div>

  <form method="post" action="">
    <div class="form-group">
      <i class="bi bi-person-circle"></i>
      <input type="text" name="nom" class="form-control" placeholder="Nom d'utilisateur" required>
    </div>

    <div class="form-group">
      <i class="bi bi-shield-lock-fill"></i>
      <input type="password" name="password" class="form-control" placeholder="Mot de passe sécurisé" required>
    </div>

    <button type="submit" class="btn btn-register" name="formconnect">
      <i class="bi bi-check-circle me-2"></i>Créer un compte
    </button>

    <a href="connexion.php" class="login-link">Déjà inscrit ? Se connecter</a>
  </form>

  <?php if (isset($erreur)): ?>
    <div class="error-message"><?= $erreur ?></div>
  <?php endif; ?>
</div>

</body>
</html>
