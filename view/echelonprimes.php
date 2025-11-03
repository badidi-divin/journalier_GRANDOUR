<?php 
    session_start(); 
    include '../bdd/connexion.php'; 
    include '../model/selection_prime.php'; 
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
        <h3 class="mb-4">Grille des Primes</h3>
        <div class="card mb-4">
            <div class="card-header">Recherche & Actions</div>
            <div class="card-body">
                <form method="get" class="row g-2">
                    <div class="col-md-4">
                        <input type="text" name="mot1" class="form-control" placeholder="designation..." value="<?= htmlspecialchars($mot1 ?? '') ?>">
                    </div>
                    <div class="col-auto">
                        <button type="submit" class="btn btn-success btn-icon"><i class="bi bi-search"></i> Rechercher</button>
                    </div>
                    <div class="col-auto">
                        <a href="ajout-Grille.php" class="btn btn-primary btn-icon"><i class="bi bi-plus-circle"></i> Ajouter</a>
                    </div>
                    <div class="col-auto">
                        <a href="imprimer-grille.php" class="btn btn-danger btn-icon"><i class="bi bi-printer"></i> Imprimer</a>
                    </div>
                   
                </form>
            </div>
        </div>

        <!-- Tableau -->
        <div class="card">
            <div class="card-header">GRILLE DES PRIMES</div>
            <div class="card-body table-responsive">
                <table class="table table-bordered table-hover align-middle">
                    <thead>
                        <tr>
                            <th>id</th>
                            <th>Type_Prime</th>
                            <th>Grade</th>
                            <th>Ancienneté_Min</th>
                            <th>Ancienneté_Max</th>
                            <th>Montant_de_Base</th>
                            <th>Pourcentage_majoration</th>
                            <th>Montant_Total</th>
                            <th>Dates</th>
                            <th colspan="2" class="text-center">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while ($et = $resultat->fetch()) { ?>
                            <tr>
                                <td><?= htmlspecialchars($et['id']) ?></td>
                                <td><?= htmlspecialchars($et['type_prime']) ?></td>
                                <td><?= htmlspecialchars($et['grade']) ?></td>
                                <td><?= htmlspecialchars($et['anciennete_min']) ?></td>
                                <td><?= htmlspecialchars($et['anciennete_max']) ?></td>
                                <td><?= htmlspecialchars($et['montant_base']) ?>CDF</td>
                                <td><?= htmlspecialchars($et['pourcentage_majoration']) ?></td>
                                <td><?= htmlspecialchars($et['montant_total']) ?>CDF</td>
                                <td><?= htmlspecialchars($et['dates']) ?></td>
                                <td class="text-center">
                                    <a href="editer-grille.php?id=<?= urlencode($et['id']) ?>" class="btn btn-warning btn-sm btn-icon"><i class="bi bi-pencil-square"></i> Editer</a>
                                </td>
                                <td class="text-center">
                                    <a onclick="return confirm('Confirmer la suppression ?');" href="../model/supprimer-grille.php?id=<?= urlencode($et['id']) ?>" class="btn btn-danger btn-sm btn-icon"><i class="bi bi-trash"></i> Supprimer</a>
                                </td>
                            </tr>
                        <?php } ?>
                        <?php if ($resultat->rowCount() === 0): ?>
                            <tr>
                                <td colspan="12" class="text-center text-muted">Aucune Grille trouvée.</td>
                            </tr>
                        <?php endif ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
</body>
</html>
