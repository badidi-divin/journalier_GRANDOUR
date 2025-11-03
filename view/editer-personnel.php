<?php 
session_start();
require_once '../bdd/connexion.php';
require_once '../model/edit-personnel.php';
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Gestion des Journaliers</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        body {
            margin: 0;
            padding: 0;
            font-family: 'Segoe UI', sans-serif;
            background-color: #f8f9fa;
        }

        .wrapper {
            display: flex;
            height: 100vh;
            overflow: hidden;
        }

        .sidebar {
            width: 250px;
            background-color: #002147;
            color: white;
            flex-shrink: 0;
            display: flex;
            flex-direction: column;
            padding-top: 20px;
        }

        .sidebar .nav-link {
            color: white;
            padding: 10px 20px;
            display: block;
            text-decoration: none;
            transition: 0.3s;
        }

        .sidebar .nav-link:hover,
        .sidebar .nav-link.active {
            background-color: #c8102e;
            border-radius: 5px;
        }

        .main-content {
            flex-grow: 1;
            padding: 30px;
            overflow-y: auto;
        }

        .card-header {
            background: linear-gradient(90deg, #002147, #c8102e);
            color: #fff;
            font-weight: bold;
        }

        h3 {
            color: #c8102e;
        }

        .btn-icon i {
            margin-right: 5px;
        }

        .table th {
            background-color: #dee2e6;
            color: #002147;
        }

        .table td,
        .table th {
            vertical-align: middle;
        }

        .header-bar {
            background-color: white;
            padding: 15px 30px;
            border-bottom: 1px solid #dee2e6;
        }

        .header-bar h5 {
            color: #002147;
            margin: 0;
            font-weight: bold;
        }
    </style>
</head>
<body>
<div class="wrapper">
    <!-- Sidebar -->
    <?php
        include 'menu.php';
    ?>
    <!-- Main Content -->
    <div class="main-content">

<div class="container">
    <div class="form-container">
        <h3 class="form-title">ÉDITION</h3>

        <form method="post" action="" enctype="multipart/form-data">
            <div class="mb-3">
                <label class="form-label">Nom</label>
                <input type="text" name="nom" class="form-control" required value="<?= htmlspecialchars($userinfo['nom']) ?>">
            </div>

            <div class="mb-3">
                <label class="form-label">Post-nom</label>
                <input type="text" name="postnom" class="form-control" required value="<?= htmlspecialchars($userinfo['postnom']) ?>">
            </div>

            <div class="mb-3">
                <label class="form-label">Prénom</label>
                <input type="text" name="prenom" class="form-control" required value="<?= htmlspecialchars($userinfo['prenom']) ?>">
            </div>

            <div class="mb-3">
                <label class="form-label">Sexe</label>
                <select name="sexe" class="form-select" required>
                    <option value="M" <?= $userinfo['sexe'] === 'M' ? 'selected' : '' ?>>Masculin</option>
                    <option value="F" <?= $userinfo['sexe'] === 'F' ? 'selected' : '' ?>>Féminin</option>
                </select>
            </div>

            <div class="mb-3">
                <label class="form-label">Téléphone</label>
                <input type="text" name="tel" class="form-control" required value="<?= htmlspecialchars($userinfo['tel']) ?>">
            </div>

            <div class="mb-3">
                <label class="form-label">Adresse complète</label>
                <input type="text" name="adresse" class="form-control" required value="<?= htmlspecialchars($userinfo['adresse']) ?>">
            </div>
            <button type="submit" class="btn btn-primary btn-submit" name="formconnect">Enregistrer les modifications</button>

            <?php if (isset($erreur)): ?>
                <div class="error-message"><?= htmlspecialchars($erreur) ?></div>
            <?php endif; ?>
        </form>
    </div>
</div>

</body>
</html>
