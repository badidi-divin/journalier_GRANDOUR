<?php  
	$mot1=isset($_GET['mot1'])?$_GET['mot1']:"";
	
	$requete="SELECT * FROM presence";	
	
	$resultat=$pdo->query($requete);
