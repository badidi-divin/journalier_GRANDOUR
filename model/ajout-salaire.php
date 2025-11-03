<?php 
	
	if (isset($_POST['formconnect'])) {
    //Lecture des données saisie par le user
    $matricule=htmlspecialchars($_POST['matricule']);

    $requser=$pdo->prepare("SELECT * FROM personnels WHERE matricule=?");
	$requser->execute(array($matricule));
	$userinfo=$requser->fetch();
	$absence=$_POST['absence'];
	$ipr=$_POST['ipr'];

	$date1=$userinfo['date_embauche'];
	$salbase=$userinfo['salbase'];
	$transport=$userinfo['transport'];

    $anciennete=date('Y')-$date1;
    
    $salbrut=$salbase+$transport;

    if ($anciennete>=5){
    	$prime=50;
    }else{
    	$prime=0;
    }

    $salnet=(($salbase+$transport)-($absence+$ipr))+$prime;

    $errors=array();
	
	//Création de l'objet prepare et envoie de la requête
	$ps=$pdo->prepare("INSERT INTO salaire(matricule,anciennete,absence,salbase,transport,prime,salnet,mois,annee,ipr,statut)VALUES(?,?,?,?,?,?,?,?,?,?,?)");
	//Pour bien recupere les données on crée un table de parametre
	$params=array($matricule,$anciennete,$absence,$salbase,$transport,$prime,$salnet,date('m'),date('y'),$ipr,'Non payé');
	//Execution de la requête par leur paramètre en ordre 
	$ps->execute($params);
	// Pour recuperer l'id du user
	?>
	<script type="text/javascript">
		alert('Enregistrement Effectué avec Succès!')
	</script>
	<script>
		window.open('salaire.php','_self')
	</script>
	<?php	
		exit();
	}