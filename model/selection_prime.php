<?php  
	$mot1=isset($_GET['mot1'])?$_GET['mot1']:"";
	
	$requete="SELECT * FROM grille_primes WHERE type_prime LIKE '%$mot1%'";	
	
	$resultat=$pdo->query($requete);
