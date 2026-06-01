
<?php

ini_set('display_errors', 1);
error_reporting(E_ALL);

$host = "127.0.0.1";
$user = "root";
$password = "";
$db = "universite";
$port = 3306;

$conn = new mysqli($host, $user, $password, $db, $port);

if ($conn->connect_error) {
    die("Erreur connexion : " . $conn->connect_error);
}

echo "Connexion MySQL OK";

?>