<?php
 require_once('../bdd/connexion.php');

if (isset($_POST['formconnect'])) {
    //Lecture des données saisie par le user
    $type_prime=htmlspecialchars($_POST['type_prime']);
    $fonction=htmlspecialchars($_POST['fonction']);
    $anciennete_min=htmlspecialchars($_POST['anciennete_min']);
    $anciennete_max=htmlspecialchars($_POST['anciennete_max']);
    $montant_base=htmlspecialchars($_POST['montant_base']);
    $pourcentage_majoration=htmlspecialchars($_POST['pourcentage_majoration']);

    $montant_total=$montant_base+(($montant_base*$pourcentage_majoration)/100);

   	$errors=array();
	
	//Création de l'objet prepare et envoie de la requête
	$ps=$pdo->prepare("INSERT INTO grille_primes(type_prime,grade,anciennete_min,anciennete_max,montant_base,pourcentage_majoration,montant_total)VALUES(?,?,?,?,?,?,?)");
	//Pour bien recupere les données on crée un table de parametre
	$params=array($type_prime,$fonction,$anciennete_min,$anciennete_max,$montant_base,$pourcentage_majoration,$montant_total);
	//Execution de la requête par leur paramètre en ordre 
	$ps->execute($params);
	// Pour recuperer l'id du user
	?>
	<script type="text/javascript">
		alert('Enregistrement Effectué avec Succès!')
	</script>
	<script>
		window.open('echelonprimes.php','_self')
	</script>
	<?php	
		exit();
	}