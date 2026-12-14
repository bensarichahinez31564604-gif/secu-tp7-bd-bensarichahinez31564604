<?php
// Configuration de la connexion au SGBD (Slides 80-81)
$host     = "localhost";
$user     = "root";
$password = "";
$dbname   = "db_persons";
$port     = 3306;

// Data Source Name (DSN) du connecteur PDO (Slides 76-77, 82)
$dsn = "mysql:host=".$host.";dbname=".$dbname.";port=".$port;

// Création d'une instance de la classe PDO : connexion au SGBD (Slide 82)
$pdo = new PDO($dsn, $user, $password);

// Construction de la requête à exécuter (Slide 83)
$stmt = $pdo->query("SELECT * FROM person");
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Persons</title>
</head>
<body>
    <h1>Result:</h1>
    <!-- Tableau HTML qui affiche tous les champs (Slide 85) -->
    <table border="1">
    <?php
    // Parcours des données, stockées dans un tableau associatif (Slide 84)
    while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
        // Une ligne du tableau HTML pour chaque personne (Slide 85)
        echo "<tr>";
        echo "<td>" . $row["id"] . "</td>";
        echo "<td>" . $row["nom"] . "</td>";
        echo "<td>" . $row["prenom"] . "</td>";
        echo "<td>" . $row["points"] . "</td>";
        echo "</tr>";
    }
    ?>
    </table>
</body>
</html>