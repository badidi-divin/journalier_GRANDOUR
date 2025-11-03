<?php  
	$mot1=isset($_GET['mot1'])?$_GET['mot1']:"";
	
	$requete="SELECT * FROM categories_agents WHERE designation LIKE '%$mot1%'";	
	
	$resultat=$pdo->query($requete);
