<?php
	session_start();
	require_once '../bdd/connexion.php';
	 include '../model/selection_prime.php'; 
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
    <div class="container">
        <h2 class="title">GRILLE DES PRIMES</h2>
		<div class="col-md-12 col-xs-12 spacer">
				<!--un div encadrer ayant pusierus categorie dont n a utiliser info  -->
					<!-- titre dans bootstrap -->
					<!-- Le corps du tableau où l'on mettra le contenu -->
					<div class="panel-body">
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
			
    <script>
        document.addEventListener("DOMContentLoaded", function () {
            window.print();
        });
    </script>
		
</body>
</html>
