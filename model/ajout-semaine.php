<?php
 require_once('../bdd/connexion.php');

if (isset($_POST['formconnect'])) {
    //Lecture des données saisie par le user
    $date_debut=htmlspecialchars($_POST['date_debut']);
    $date_fin=htmlspecialchars($_POST['date_fin']);
   	$errors=array();
	
	//Création de l'objet prepare et envoie de la requête
	$ps=$pdo->prepare("INSERT INTO semaine(date_debut,date_fin)VALUES(?,?)");
	//Pour bien recupere les données on crée un table de parametre
	$params=array($date_debut,$date_fin);
	//Execution de la requête par leur paramètre en ordre 
	$ps->execute($params);
	// Pour recuperer l'id du user
	?>
	<script type="text/javascript">
		alert('Enregistrement Effectué avec Succès!')
	</script>
	<script>
		window.open('semaine.php','_self')
	</script>
	<?php	
		exit();
	}