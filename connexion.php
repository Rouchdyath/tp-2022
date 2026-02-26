<?php
$hostname ="localhost";
$username = "root";
$password ="";
$databases ="tresor";

$connexion = mysqli_connect($hostname, $username,$password,$databases);
// vérification
if(!$connexion){
    echo "connexion échouée";
} 
?>