<?php
session_start();
require_once '../bdd/connexion.php';
include '../model/selection_categorie.php'; 
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Liste du Personnel</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        @media print {
            body {
                margin: 0;
            }
        }

        body {
            background-color: #f8f9fa;
            padding: 20px;
        }

        h2.title {
            text-align: center;
            margin-bottom: 30px;
            font-weight: bold;
            color: #343a40;
        }

        .table th, .table td {
            vertical-align: middle;
            font-size: 14px;
        }

        .print-container {
            background-color: white;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
        }
    </style>
</head>
<body>
    <div class="container print-container">
        <h2 class="title">LISTE DES SALLES D'EXAMENS</h2>

        <div class="table-responsive">
		<table class="table table-bordered table-hover align-middle">
                    <thead>
                        <tr>
                            <th>id</th>
                            <th>Designation</th>
                            <th>Code_Abregé</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while ($et = $resultat->fetch()) { ?>
                            <tr>
                                <td><?= htmlspecialchars($et['id']) ?></td>
                                <td><?= htmlspecialchars($et['designation']) ?></td>
                                <td><?= htmlspecialchars($et['code_abrege']) ?></td>
                            </tr>
                        <?php } ?>
                        <?php if ($resultat->rowCount() === 0): ?>
                            <tr>
                                <td colspan="12" class="text-center text-muted">Aucune catégorie trouvée.</td>
                            </tr>
                        <?php endif ?>
                    </tbody>
                </table>
    </div>

    <script>
        document.addEventListener("DOMContentLoaded", function () {
            window.print();
        });
    </script>
</body>
</html>
