<?php
 require_once('../bdd/connexion.php');

if (isset($_POST['formconnect'])) {
    //Lecture des données saisie par le user
    $matricule=round(date('Ymdhis'));
    $nom=htmlspecialchars($_POST['nom']);
    $postnom=htmlspecialchars($_POST['postnom']);
    $prenom=htmlspecialchars($_POST['prenom']);
    $sexe=htmlspecialchars($_POST['sexe']);
    $tel=htmlspecialchars($_POST['tel']);
    $adresse=htmlspecialchars($_POST['adresse']);
   	$errors=array();

	
	
	//Création de l'objet prepare et envoie de la requête
	$ps=$pdo->prepare("INSERT INTO personnels(matricule,nom,postnom,prenom,sexe,tel,adresse)VALUES(?,?,?,?,?,?,?)");
	//Pour bien recupere les données on crée un table de parametre
	$params=array($matricule,$nom,$postnom,$prenom,$sexe,$tel,$adresse);
	//Execution de la requête par leur paramètre en ordre 
	$ps->execute($params);
	// Pour recuperer l'id du user
	?>
	<script type="text/javascript">
		alert('Enregistrement Effectué avec Succès!')
	</script>
	<script>
		window.open('journalier.php','_self')
	</script>
	<?php	
		exit();
	}