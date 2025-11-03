<?php
 require_once('../bdd/connexion.php');

if (isset($_POST['formconnect'])) {
    //Lecture des données saisie par le user
    $nom=htmlspecialchars($_POST['nom_service']);
   	$errors=array();

	//Création de l'objet prepare et envoie de la requête
	$ps=$pdo->prepare("INSERT INTO service(nom_service)VALUES(?)");
	//Pour bien recupere les données on crée un table de parametre
	$params=array($nom);
	//Execution de la requête par leur paramètre en ordre 
	$ps->execute($params);
	// Pour recuperer l'id du user
	?>
	<script type="text/javascript">
		alert('Enregistrement Effectué avec Succès!')
	</script>
	<script>
		window.open('service.php','_self')
	</script>
	<?php	
		exit();
	}