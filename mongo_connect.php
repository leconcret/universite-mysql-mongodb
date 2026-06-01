
<?php
require 'vendor/autoload.php'; // si tu utilises Composer

// Connexion à MongoDB (localhost par défaut, port 27017)
$client = new MongoDB\Client("mongodb://localhost:27017");

// Sélection de la base et de la collection
$mongodb = $client->universite;        // base MongoDB
$etudiantsCollection = $mongodb->etudiants; // collection MongoDB
?>