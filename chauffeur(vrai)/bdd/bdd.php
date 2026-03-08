<?php

	try{
		$users = "root";
		$pass = "root";
		$bdd = new PDO ('mysql:host=localhost;dbname=ctv',$users,$pass);

	}catch (PDOException $e){
		print "Erreur! :" . $e->getMessage() .
		"<br/>";
		die();
	}

?>