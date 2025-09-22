<meta charset="utf-8">
<?php
try{
		session_start();
		$con= new PDO('mysql:host=localhost','root','');

		$create=$con->prepare("CREATE DATABASE if not exists gestion_stagiaires ");
		$create->execute();

		$con= new PDO('mysql:host=localhost; dbname=gestion_stagiaires','root','');
		
		//creation de la table prpduits
		$create=$con->prepare("CREATE TABLE IF NOT EXISTS filiere(idFiliere int(4) auto_increment primary key, nomFiliere varchar(50), niveau varchar(50)");
		$create->execute();
		echo "table client creee avec succes <br>";

		$create=$con->prepare("CREATE TABLE IF NOT EXISTS stagiaire(idStagiaire int(4) auto_increment primary key,nom varchar(50),prenom varchar(50), civilite varchar(1), photo varchar(100), idFiliere int(4)");
		###SSS$Alter table satagiaire add constraint foreign key(idFiliere) references filiere(idFiliere);
		$create->execute();
        echo "table cmd impot creee avec succes <br>";

        $create=$con->prepare("CREATE TABLE IF NOT EXISTS utilisateur( idUser int(4) auto_increment primary key,login varchar(50),email varchar(255),role varchar(50), etat int(1), pwd varchar(255)");
		$create->execute();
        echo "table ligne_cmd creee avec succes <br>";

		$create=$con->prepare("CREATE TABLE IF NOT EXISTS personne(idStagiaire int(4) auto_increment primary key,nom varchar(50),prenom varchar(50), adresse varchar(50), sex VARCHAR(10)");
		$create->execute();
        echo "table produits creee avec succes <br>";
             
        $insert=$con->exec( "INSERT INTO `adminstrateur` (noms,numphone,mdp)values('admin','1234','1234')");
        echo ("succes");

}
catch (exception $erreurs){
		die ("une erreur s'estproduite ".$erreurs);
}

?>
