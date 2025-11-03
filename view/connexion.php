<?php 
  session_start();
  require_once '../bdd/connexion.php';
  require_once '../model/authentification.php';
?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <title>Connexion | Grandour - Gestion de Journaliers</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
  <style>
    body {
      background: url("https://images.unsplash.com/photo-1521791136064-7986c2920216?auto=format&fit=crop&w=1350&q=80") 
                  no-repeat center center/cover;
      height: 100vh;
      display: flex;
      align-items: center;
      justify-content: center;
      font-family: 'Segoe UI', sans-serif;
      margin: 0;
    }

    .login-container {
      background: rgba(255, 255, 255, 0.15);
      backdrop-filter: blur(12px);
      border-radius: 20px;
      box-shadow: 0 8px 40px rgba(0, 0, 0, 0.25);
      padding: 40px 35px;
      width: 100%;
      max-width: 420px;
      color: #fff;
    }

    .login-title {
      font-size: 24px;
      font-weight: 700;
      text-align: center;
      margin-bottom: 25px;
      color: #ffffff;
    }

    .form-control {
      border-radius: 12px;
      padding: 12px 15px;
      background: rgba(255, 255, 255, 0.85);
    }

    .form-group {
      position: relative;
      margin-bottom: 20px;
    }

    .form-group i {
      position: absolute;
      left: 12px;
      top: 50%;
      transform: translateY(-50%);
      color: #0056b3;
      font-size: 18px;
    }

    .form-group input {
      padding-left: 40px;
    }

    .btn-login {
      background: linear-gradient(45deg, #0066ff, #00c6ff);
      color: #fff;
      padding: 12px;
      border-radius: 30px;
      font-weight: bold;
      transition: transform 0.3s ease, box-shadow 0.3s ease;
      border: none;
    }

    .btn-login:hover {
      transform: translateY(-2px);
      box-shadow: 0 6px 15px rgba(0, 102, 255, 0.5);
    }

    .text-register {
      text-align: center;
      margin-top: 18px;
      font-size: 14px;
      color: #e0e0e0;
    }

    .text-register a {
      color: #00c6ff;
      text-decoration: none;
    }

    .text-register a:hover {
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

<div class="login-container">
  <div class="login-logo text-center mb-3">
      <i class="bi bi-people-fill" style="font-size: 40px; color: #00c6ff;"></i>
  </div>
  <div class="login-title">Connexion à Grandour</div>

  <form method="post" action="">
    <div class="form-group">
      <i class="bi bi-person-fill"></i>
      <input type="text" name="nom" class="form-control" placeholder="Nom d'utilisateur" required>
    </div>

    <div class="form-group">
      <i class="bi bi-lock-fill"></i>
      <input type="password" name="password" class="form-control" placeholder="Mot de passe" required>
    </div>

    <button type="submit" class="btn btn-login w-100" name="formconnect">
      <i class="bi bi-box-arrow-in-right me-2"></i> Se connecter
    </button>

    <div class="text-register">
      Pas encore de compte ? <a href="inscription.php">Créer un compte</a>
    </div>
  </form>

  <?php if (isset($erreur)): ?>
    <div class="error-message"><?= $erreur ?></div>
  <?php endif; ?>
</div>

</body>
</html>
