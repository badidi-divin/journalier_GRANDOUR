<?php
session_start();
require_once '../bdd/connexion.php';
require_once '../model/ajout-salaire.php';
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Gestion du Personnel</title>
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
<div class="container-fluid col-xd-12 col-md-6 col-md-offset-3">
    <div class="card">
        <h2>AJOUT SALAIRE</h2>
        <div class="card-header">
                <form method="post" action="" enctype="multipart/form-data">
                    <!-- Matricule -->
                    <div class="mb-3">
                        <label for="matricule" class="form-label">Matricule du personnel</label>
                        <select name="matricule" id="matricule" class="form-select" required>
                            <option selected disabled>Choisissez un agent</option>
                            <?php
                                $ps = $pdo->prepare("SELECT * FROM personnels");
                                $ps->execute();
                                while ($s = $ps->fetch(PDO::FETCH_OBJ)) {
                                    echo "<option value=\"$s->matricule\">$s->matricule - $s->nom $s->prenom - $s->nom $s->salbase USD</option>";
                                }
                            ?>
                        </select>
                    </div>

                    <!-- Absence non justifiée -->
                    <div class="mb-3">
                        <label for="absence" class="form-label">Absence Non Justifiée ($)</label>
                        <input type="number" name="absence" id="absence" class="form-control" required>
                    </div>
					  <!-- Absence non justifiée -->
					<div class="mb-3">
                        <label for="absence" class="form-label">IPR ($)</label>
                        <input type="number" name="ipr"  class="form-control" required>
                    </div>

                    <!-- Bouton Enregistrer -->
                    <div class="text-end">
                        <button type="submit" class="btn btn-danger" name="formconnect">
                            <i class="bi bi-save"></i> Enregistrer
                        </button>
                    </div>
                </form>

                <!-- Message d'erreur -->
                <?php if (isset($erreur)): ?>
                    <div class="alert alert-danger mt-3">
                        <?= htmlspecialchars($erreur) ?>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

</body>
</html>
