<?php
 require_once('../bdd/connexion.php');

if (isset($_POST['formconnect'])) {
    //Lecture des données saisie par le user
    $code_eleve=htmlspecialchars($_POST['code_journalier']);
    $id_semaine=htmlspecialchars($_POST['id_semaine']);
    $id_jour=htmlspecialchars($_POST['id_jour']);
    $id_service=htmlspecialchars($_POST['id_service']);
    $statut=htmlspecialchars($_POST['statut']);
    $observation=htmlspecialchars($_POST['observation']);
    $montant=htmlspecialchars($_POST['montant']);
   
   	$errors=array();
	
	//Création de l'objet prepare et envoie de la requête
	$ps=$pdo->prepare("INSERT INTO presence(code_journalier,id_semaine,id_jour,id_service,statut,observation,montant)VALUES(?,?,?,?,?,?,?)");
	//Pour bien recupere les données on crée un table de parametre
	$params=array($code_eleve,$id_semaine,$id_jour,$id_service,$statut,$observation,$montant);
	//Execution de la requête par leur paramètre en ordre 
	$ps->execute($params);
	// Pour recuperer l'id du user
	?>
	<script type="text/javascript">
		alert('Enregistrement Effectué avec Succès!')
	</script>
	<script>
		window.open('presence.php','_self')
	</script>
	<?php	
		exit();
	}