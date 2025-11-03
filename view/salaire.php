<?php
session_start();
$id = 1;
require_once("../bdd/connexion.php");
require_once('../model/selection_salaire.php');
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
<!-- Contenu principal -->
<!-- Contenu principal -->
<div class="main-content">
    <div class="container-fluid">
        <h3 class="mb-4 text-primary fw-bold">Calcul de Salaire Mensuel</h3>

        <!-- Zone de recherche -->
        <div class="card mb-4">
            <div class="card-header">Recherche & Actions</div>
            <div class="card-body">
            <form method="get" action="" class="form-inline justify-content-center search-form">
                <div class="form-group">
                    <label for="mot1" class="mr-2">Matricule :</label>
                    <input type="text" name="mot1" class="form-control" placeholder="Mettez le Matricule" value="<?php echo isset($mot1) ? htmlspecialchars($mot1) : ''; ?>">
                </div><br>
                <div class="form-group">
                    <button type="submit" class="btn btn-success mr-2">Rechercher</button>
                    <a href="ajout-Salaire.php" class="btn btn-primary mr-2">Ajouter</a>
                    <a href="imprimer-salaire.php" class="btn btn-danger">Imprimer</a>
                </div>
            </form>
        </div>

           <!-- Tableau -->
           <div class="card">
            <div class="card-body table-responsive">
                <table class="table table-bordered table-striped align-middle">
                    <thead class="table-dark">
                        <tr>
                            <th>#</th>
                            <th>Matricule</th>
                            <th>Ancienneté</th>
                            <th>Absence($)</th>
                            <th>Salaire_de_base($)</th>
                            <th>Transport($)</th>
                            <th>Prime($)</th>
                            <th>IPR($)</th>
                            <th>Mois</th>
                            <th>Année</th>
                            <th>Statut</th>
                            <th>Salaire_net($)</th>
                            <th>Dates</th>
                            <th colspan="3">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while ($et = $resultat->fetch()) { ?>
                            <tr>
                                <td><?php echo $id++; ?></td>
                                <td><?php echo htmlspecialchars($et['matricule']); ?></td>
                                <td><?php echo htmlspecialchars($et['anciennete']); ?></td>
                                <td><?php echo htmlspecialchars($et['absence']); ?></td>
                                <td><?php echo htmlspecialchars($et['salbase']); ?></td>
                                <td><?php echo htmlspecialchars($et['transport']); ?></td>
                                <td><?php echo htmlspecialchars($et['prime']); ?></td>
                                <td><?php echo htmlspecialchars($et['ipr']); ?></td>
                                <td><?php echo htmlspecialchars($et['mois']); ?></td>
                                <td><?php echo htmlspecialchars($et['annee']); ?></td>
                                <td> <a href="../model/changer-statut.php?id=<?php echo $et['id']; ?>&statut=<?php echo $et['statut']; ?>" 
                                   class="btn btn-sm <?php echo $et['statut'] === 'payé' ? 'btn-success' : 'btn-danger'; ?>">
                                   <?php echo ucfirst($et['statut']); ?>
                                </a></td>
                                <td><?php echo htmlspecialchars($et['salnet']); ?></td>
                                <td><?php echo htmlspecialchars($et['dates']); ?></td>
                                <td>
                                    <a href="../model/supprimer-salaire.php?id=<?php echo $et['id']; ?>" class="btn btn-danger btn-sm" onclick="return confirm('Êtes-vous sûr de vouloir supprimer ce salaire ?');">Supprimer</a>
                                </td>
                              
                                <td>
                                    <a href="bulletin-salaire.php?id=<?php echo $et['id']; ?>" class="btn btn-success btn-sm">Bulletin</a>
                                </td>
                            
                            </tr>
                        <?php } ?>
                        <?php if ($resultat->rowCount() === 0): ?>
                            <tr><td colspan="14">Aucun salaire trouvé.</td></tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    <script>
document.addEventListener("DOMContentLoaded", function () {
    document.querySelectorAll(".toggle-statut").forEach(function (button) {
        button.addEventListener("click", function () {
            var id = this.dataset.id;
            var currentStatut = this.dataset.statut;

            fetch("../model/changer-statut.php", {
                method: "POST",
                headers: {
                    "Content-Type": "application/x-www-form-urlencoded"
                },
                body: `id=${id}&statut=${currentStatut}`
            })
            .then(response => response.text())
            .then(newStatut => {
                this.dataset.statut = newStatut;
                this.textContent = newStatut === "payé" ? "Payé" : "Non payé";
                this.className = "btn toggle-statut " + (newStatut === "payé" ? "btn-success" : "btn-danger");
            });
        });
    });
});
    </script>
</body>
</html>
