<?php
$servername = "localhost";
$dbname = "tily_eto_madagasikara";
$username = "root";
$password = "";
try {
    $bdd = new PDO("mysql:host=$servername;dbname=$dbname", $username, $password);
    $bdd->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    // echo "tafiditra ny anao";
} catch (PDOException $e) //$e capturer erreur
{
    echo "tsy tafiditra :" . $e->getMessage();
}