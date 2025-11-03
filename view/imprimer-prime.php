<?php

session_start(); 
include '../bdd/connexion.php'; 


// Requête pour récupérer tous les paiements de prime

    $sql = "SELECT * FROM affectation ORDER BY date_affectation DESC";
	$resultat = $pdo->query($sql);
	?>
<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>Tableau de Bord</title>
	<link rel="stylesheet" href="../includes/css/bootstrap.css">
	<style type="text/css">
		@page
		{
			size:A4;
			margin:0; 

		}
		#print-btn{
			display: none;
			visibility: none;
		}
		.margetop{
			margin-top: 60px;
		}
		.spacer{
			margin-top: 10px;
		}
		.space{
			margin-top: 70px;
		}
		.spac{
			margin-top: 80px;
		}
		.a{
			text-align:center;
			text-decoration: blink;
		}
	</style>
</head>
<body>
	<!--************************ Header ***********************************-->
	<!-- Navigation -->

			<div class="container headings text-center margetop" >
                <img src="logo.gif" width="50" height="80" alt="">
				<h2 class=" pt-1" style="font-weight: bold;">ISPT-KIN</h2>			
			</div>
		<div class="col-md-12 col-xs-12 spacer">
				<!--un div encadrer ayant pusierus categorie dont n a utiliser info  -->
				<div class="panel panel-info spacer">
					<!-- titre dans bootstrap -->
					<div class="panel-heading">
						LISTE DES AFFECTATIONS DANS DES SALLES D'EXAMENS
					</div>	
					<!-- Le corps du tableau où l'on mettra le contenu -->
					<div class="panel-body">
						<table class="table table-bordered table-hover align-middle">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Etudiant</th>
                            <th>Salles</th>
                            <th>Date Affectation</th>
                           
                        </tr>
                    </thead>
                    <tbody>
                        <?php if ($resultat && $resultat->rowCount() > 0): ?>
                            <?php $i = 1; while ($row = $resultat->fetch(PDO::FETCH_ASSOC)) : ?>
                                <tr>
                                    <td><?= $i++ ?></td>
                                    
                                    <td><?php
                                    $code=$row['code_etudiant'];
                                        $sql="SELECT * FROM personnels WHERE id='$code'";
                                        $req=$pdo->query($sql);
                                        $info=$req->fetch();
                                    echo "ID: ".$info['id']."- Identité: ".$info['nom']." ".$info['postnom']." ".$info['prenom']."- Promotion: ".$info['date_embauche']."- Option: ".$info['fonction']; ?></td>
                                    <td><?php
                                     $code2=$row['id_salle'];
                                        $sql2="SELECT * FROM categories_agents WHERE id='$code2'";
                                        $req2=$pdo->query($sql2);
                                        $info2=$req2->fetch();
                                    echo $info2['designation']; ?></td>
                                    <td><?= htmlspecialchars($row['date_affectation']) ?></td>
                                   
                                </tr>
                            <?php endwhile; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="8" class="text-center text-muted">Aucune Affectation</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
						<div class="text-center">
							<button onclick="window.print();" class="btn btn-primary">Print</button>
						</div>	
					</div>
				</div>	
			</div>
		
</body>
</html>
