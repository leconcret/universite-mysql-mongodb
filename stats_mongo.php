
<?php

require 'vendor/autoload.php';

$client = new MongoDB\Client("mongodb://localhost:27017");

$collection = $client->universite->etudiants;

// total
$total = $collection->countDocuments();

// par filiere
$filiere_cursor = $collection->aggregate([
[
'$group' => [
'_id' => '$Filiere',
'count' => ['$sum' => 1]
]
]
]);

$filiere_labels = [];
$filiere_data = [];

foreach ($filiere_cursor as $doc) {

$filiere_labels[] = $doc->_id;
$filiere_data[] = $doc->count;

}


// par annee
$annee_cursor = $collection->aggregate([
[
'$group' => [
'_id' => '$AnneeEntre',
'count' => ['$sum' => 1]
]
],
[
'$sort' => ['_id'=>1]
]
]);

$annee_labels = [];
$annee_data = [];

foreach ($annee_cursor as $doc) {

$annee_labels[] = $doc->_id;
$annee_data[] = $doc->count;

}

echo json_encode([
"total"=>$total,
"filiere_labels"=>$filiere_labels,
"filiere_data"=>$filiere_data,
"annee_labels"=>$annee_labels,
"annee_data"=>$annee_data
]);