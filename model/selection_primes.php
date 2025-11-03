<?php  
	$mot1=isset($_GET['mot1'])?$_GET['mot1']:"";
	
	$requete="SELECT * FROM types_primes WHERE designation LIKE '%$mot1%'";	
	
	$resultat=$pdo->query($requete);
