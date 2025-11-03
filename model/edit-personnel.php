<?php
	$requser=$pdo->prepare("SELECT * FROM personnels WHERE matricule=?");
	$requser->execute(array($_GET['id']));
	$userinfo=$requser->fetch();
		
		// Uploader photo
	if (isset($_POST['formconnect'])) {
    //Lecture des données saisie par le user
    $nom=htmlspecialchars($_POST['nom']);
    $postnom=htmlspecialchars($_POST['postnom']);
    $prenom=htmlspecialchars($_POST['prenom']);
    $sexe=htmlspecialchars($_POST['sexe']);
    $tel=htmlspecialchars($_POST['tel']);
    $adresse=htmlspecialchars($_POST['adresse']);
   	$errors=array();
	
	//Création de l'objet prepare et envoie de la requête
	$ps=$pdo->prepare("UPDATE personnels SET nom=?,postnom=?,prenom=?,sexe=?,tel=?,adresse=? WHERE matricule=?");
	//Pour bien recupere les données on crée un table de parametre
	$params=array($nom,$postnom,$prenom,$sexe,$tel,$adresse,$_GET['id']);
	//Execution de la requête par leur paramètre en ordre 
	$ps->execute($params);
	// Pour recuperer l'id du user
	?>
	<script type="text/javascript">
		alert('Modifiée Effectuée avec Succès!')
	</script>
	<script>
		window.open('journalier.php','_self')
	</script>
	<?php	
		exit();
	}