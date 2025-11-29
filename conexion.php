<?php
$serveur="localhost";
$utilisateur="root";
$motpasse="";
$nombase="maladiesiliencieuses";
//Connexion à la BD
$conn=mysqli_connect($serveur,$utilisateur,$motpasse,$nombase);
// Vérification de la connexion
if (!$conn) {
    echo "Echec de la connexion : " . mysqli_connect_error();
    exit();
}




/*define("SERVEUR", "localhost"); 
define("NOMBASE", "librairie"); 
define("USER", "root"); 
define("MDP", ""); 

/* se connecter à Mysql */ 
//$conn = mysqli_connect(SERVEUR, USER, MDP,NOMBASE); 
/* choisir la base de données 
$base = mysql_select_db(NOMBASE,$conn);*/
?>