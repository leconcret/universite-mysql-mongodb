
<?php
// Activer l’affichage des erreurs
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

// ----------------------
// Connexion à la base MySQL
// ----------------------
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "universite";

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("<p class='message error'>Connexion échouée: " . $conn->connect_error . "</p>");
}

// Initialisation du message
$message = "";
$message_class = "";

// ----------------------
// Si le formulaire est soumis
// ----------------------
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $NumCarte = $_POST['NumCarte'];
    $Nom = $_POST['Nom'];
    $Prenoms = $_POST['Prenoms'];
    $Email = $_POST['Email'];
    $Tel = $_POST['Tel'];
    $AnneeEntre = $_POST['AnneeEntre'];
    $DateNaissance = $_POST['DateNaissance'];
    $Filiere = $_POST['Filiere'];

    // Vérifier doublon NumCarte
    $check_sql = "SELECT * FROM Etudiants WHERE NumCarte = ?";
    $stmt_check = $conn->prepare($check_sql);
    $stmt_check->bind_param("s", $NumCarte);
    $stmt_check->execute();
    $result = $stmt_check->get_result();

    if($result->num_rows > 0){
        $message = "Erreur : un étudiant avec ce NumCarte existe déjà !";
        $message_class = "error";
    } else {
        $sql = "INSERT INTO Etudiants (NumCarte, Nom, Prenoms, Email, Tel, AnneeEntre, DateNaissance, Filiere)
                VALUES (?, ?, ?, ?, ?, ?, ?, ?)";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("ssssisss", $NumCarte, $Nom, $Prenoms, $Email, $Tel, $AnneeEntre, $DateNaissance, $Filiere);

        if ($stmt->execute()) {
            $message = "Étudiant ajouté avec succès !";
            $message_class = "success";
        } else {
            $message = "Erreur : " . $stmt->error;
            $message_class = "error";
        }
        $stmt->close();
    }
    $stmt_check->close();
}
$conn->close();
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Ajouter un étudiant</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f2f4f7;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
        }
        .form-container {
            background-color: #fff;
            padding: 30px 40px;
            border-radius: 10px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.2);
            width: 400px;
        }
        h2 { text-align: center; color: #333; }
        label {
            display: block;
            margin-top: 15px;
            margin-bottom: 5px;
            font-weight: bold;
            color: #555;
        }
        input[type="text"], input[type="email"], input[type="number"], input[type="date"], select {
            width: 100%;
            padding: 8px 10px;
            border-radius: 5px;
            border: 1px solid #ccc;
            box-sizing: border-box;
        }
        input[type="submit"] {
            margin-top: 20px;
            width: 100%;
            padding: 10px;
            background-color: #007bff;
            color: white;
            border: none;
            border-radius: 5px;
            font-size: 16px;
            cursor: pointer;
            transition: background-color 0.3s ease;
        }
        input[type="submit"]:hover { background-color: #0056b3; }
        .message { text-align: center; margin-top: 15px; font-weight: bold; }
        .success { color: green; }
        .error { color: red; }
    </style>
</head>
<body>
<div class="form-container">
    <h2>Formulaire d'inscription étudiant</h2>

    <?php
    if(!empty($message)){
        echo "<p class='message $message_class'>$message</p>";
    }
    ?>

    <form action="" method="post">
        <label for="NumCarte">NumCarte :</label>
        <input type="text" name="NumCarte" id="NumCarte" required>

        <label for="Nom">Nom :</label>
        <input type="text" name="Nom" id="Nom">

        <label for="Prenoms">Prénoms :</label>
        <input type="text" name="Prenoms" id="Prenoms">

        <label for="Email">Email :</label>
        <input type="email" name="Email" id="Email">

        <label for="Tel">Téléphone :</label>
        <input type="text" name="Tel" id="Tel">

        <label for="AnneeEntre">Année d'entrée :</label>
        <input type="number" name="AnneeEntre" id="AnneeEntre">

        <label for="DateNaissance">Date de naissance :</label>
        <input type="date" name="DateNaissance" id="DateNaissance">

        <label for="Filiere">Filière :</label>
        <select name="Filiere" id="Filiere">
            <option value="BDGL">BDGL</option>
            <option value="SI">SI</option>
            <option value="RSI">RSI</option>
        </select>

        <input type="submit" value="Ajouter">
    </form>
</div>
</body>
</html>