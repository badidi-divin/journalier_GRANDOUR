<?php
 	require_once('../bdd/connexion.php');
 	$requser=$pdo->prepare("SELECT * FROM presence WHERE id_presence=?");
	$requser->execute(array($_GET['id']));
	$userinfo=$requser->fetch();
		
if (isset($_POST['formconnect'])) {
    //Lecture des données saisie par le user
    $code_eleve=htmlspecialchars($_POST['code_eleve']);
    $id_semaine=htmlspecialchars($_POST['id_semaine']);
    $id_jour=htmlspecialchars($_POST['id_jour']);
    $statut=htmlspecialchars($_POST['statut']);
    $service=htmlspecialchars($_POST['service']);
    $observation=htmlspecialchars($_POST['observation']);
   
   	$errors=array();
	
	//Création de l'objet prepare et envoie de la requête
	$ps=$pdo->prepare("UPDATE presence SET code_journalier=?,id_semaine=?,id_jour=?,statut=?,id_service,observation WHERE id_presence=?");
	//Pour bien recupere les données on crée un table de parametre
	$params=array($code_eleve,$id_semaine,$id_jour,$statut,$service,$observation,$_GET['id']);
	//Execution de la requête par leur paramètre en ordre 
	$ps->execute($params);
	// Pour recuperer l'id du user
	?>
	<script type="text/javascript">
		alert('Modification Effectué avec Succès!')
	</script>
	<script>
		window.open('presence.php','_self')
	</script>
	<?php	
		exit();
	}