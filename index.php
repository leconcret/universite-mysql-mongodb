
<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

require 'vendor/autoload.php'; // MongoDB

// Connexion MySQL
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "universite";

$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) {
    die("Erreur connexion MySQL: " . $conn->connect_error);
}

// Connexion MongoDB
$mongoClient = new MongoDB\Client("mongodb://localhost:27017");
$mongoDB = $mongoClient->universite;
$mongoCollection = $mongoDB->etudiants;

// Message
$message = "";
$message_class = "";

// -------------------------
// Formulaire soumis via POST
// -------------------------
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = intval($_POST["id"]);
    $numcarte = $_POST["numcarte"];
    $nom = $_POST["nom"];
    $prenoms = $_POST["prenoms"];
    $email = $_POST["email"];
    $tel = $_POST["tel"];
    $annee = intval($_POST["annee"]);
    $date = $_POST["date"];
    $filiere = $_POST["filiere"];

    // Vérifier NumCarte dans MySQL
    $check = $conn->prepare("SELECT * FROM Etudiants WHERE NumCarte = ?");
    $check->bind_param("s", $numcarte);
    $check->execute();
    $result = $check->get_result();

    if ($result->num_rows > 0) {
        $message = "Numéro carte déjà existant";
        $message_class = "error";
    } else {
        // Insertion MySQL
        $stmt = $conn->prepare("INSERT INTO Etudiants (IdEtuiant, NumCarte, Nom, Prenoms, Email, Tel, AnneeEntre, DateNaissance, Filiere) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("issssisss", $id, $numcarte, $nom, $prenoms, $email, $tel, $annee, $date, $filiere);

        if ($stmt->execute()) {
            // Insertion MongoDB
            $mongoCollection->insertOne([
                'IdEtuiant' => $id,
                'NumCarte' => $numcarte,
                'Nom' => $nom,
                'Prenoms' => $prenoms,
                'Email' => $email,
                'Tel' => $tel,
                'AnneeEntre' => $annee,
                'DateNaissance' => $date,
                'Filiere' => $filiere
            ]);

            $message = "Étudiant ajouté avec succès !";
            $message_class = "success";
        } else {
            $message = "Erreur insertion MySQL";
            $message_class = "error";
        }
    }
}

// -------------------------
// Compteur étudiants
// -------------------------
function getStudentCount($conn) {
    $res = $conn->query("SELECT COUNT(*) as total FROM Etudiants");
    $row = $res->fetch_assoc();
    return $row['total'];
}

// -------------------------
// Récupérer étudiants MySQL
// -------------------------
$students = $conn->query("SELECT * FROM Etudiants ORDER BY Nom ASC");
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Inscription Étudiant</title>
    <link rel="stylesheet" href="style.css">
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
</head>
<body>
<div class="container">
    <h1>Formulaire d'inscription étudiant</h1>

    <?php if($message): ?>
        <div class="message <?= $message_class ?>"><?= $message ?></div>
    <?php endif; ?>

    <div class="counter">
        Nombre d'inscrits : <span id="student-count"><?= getStudentCount($conn) ?></span>
    </div>

    <form method="POST" action="">
        <label for="id">ID Étudiant</label>
        <input type="number" name="id" id="id" required>

        <label for="numcarte">Numéro de Carte</label>
        <input type="text" name="numcarte" id="numcarte" required>

        <label for="nom">Nom</label>
        <input type="text" name="nom" id="nom" required>

        <label for="prenoms">Prénoms</label>
        <input type="text" name="prenoms" id="prenoms" required>

        <label for="email">Email</label>
        <input type="email" name="email" id="email">

        <label for="tel">Téléphone</label>
        <input type="text" name="tel" id="tel">

        <label for="annee">Année d'entrée</label>
        <input type="number" name="annee" id="annee">

        <label for="date">Date de naissance</label>
        <input type="date" name="date" id="date">

        <label for="filiere">Filière</label>
        <select name="filiere" id="filiere">
            <option value="BDGL">BDGL</option>
            <option value="RIST">RIST</option>
            <option value="CYBERSECURITE">CYBERSECURITE</option>
        </select>

        <button type="submit">Ajouter l'étudiant</button>
    </form>

    <h2>Liste des étudiants</h2>
    <?php if($students->num_rows > 0): ?>
        <table>
            <tr>
                <th>ID</th>
                <th>NumCarte</th>
                <th>Nom</th>
                <th>Prénoms</th>
                <th>Email</th>
                <th>Téléphone</th>
                <th>Année</th>
                <th>Date de naissance</th>
                <th>Filière</th>
            </tr>
            <?php while($row = $students->fetch_assoc()): ?>
            <tr>
                <td><?= $row['IdEtuiant'] ?></td>
                <td><?= $row['NumCarte'] ?></td>
                <td><?= $row['Nom'] ?></td>
                <td><?= $row['Prenoms'] ?></td>
                <td><?= $row['Email'] ?></td>
                <td><?= $row['Tel'] ?></td>
                <td><?= $row['AnneeEntre'] ?></td>
                <td><?= $row['DateNaissance'] ?></td>
                <td><?= $row['Filiere'] ?></td>
            </tr>
            <?php endwhile; ?>
        </table>
    <?php else: ?>
        <p>Aucun étudiant enregistré pour le moment.</p>
    <?php endif; ?>
</div>

<script>
// -------------------------
// Mise à jour du compteur en temps réel
// -------------------------
function updateCounter() {
    $.get("counter.php", function(data) {
        $("#student-count").text(data);
    });
}

// Rafraîchit toutes les 2 secondes
setInterval(updateCounter, 2000);
</script>
</body>
</html>