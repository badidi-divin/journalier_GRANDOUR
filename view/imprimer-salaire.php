<?php
	session_start();
	require_once '../bdd/connexion.php';
	require_once('../model/imprimer-salaire.php');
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
        <h2 class="title">CALCUL DE SALAIRE MENSUEL</h2>
		<div class="col-md-12 col-xs-12 spacer">
				<!--un div encadrer ayant pusierus categorie dont n a utiliser info  -->
					<!-- titre dans bootstrap -->
					<!-- Le corps du tableau où l'on mettra le contenu -->
					<div class="panel-body">
						<table class="table table-striped">
							<thead>
								<tr>
									<th>ID</th><th>MATRICULE</th><th>ANCIENNETE</th><th>SALBASE($)</th><th>TRANSPORT($)</th><th>ABSENCE($)</th><th>IPR($)</th><th>PRIME($)</th><th>SALAIRE NET($)</th><th>DATES</th>
								</tr>
							</thead>
							<tbody>
								<?php while ($et=$ps->fetch()){?>
								<tr>
								<td><?php  echo($et['id'])?></td>
								<td><?php  echo($et['matricule'])?></td>
								<td><?php  echo($et['anciennete'])?></td>
								<td><?php  echo($et['salbase'])?></td>
								<td><?php  echo($et['transport'])?></td>
								<td><?php  echo($et['absence'])?></td>
								<td><?php  echo($et['ipr'])?></td>
								<td><?php  echo($et['prime'])?></td>
								<td><?php  echo($et['salnet'])?></td>
								<td><?php  echo($et['dates'])?></td>
								<!--liens -->
											</tr>	
									<?php } ?>	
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
