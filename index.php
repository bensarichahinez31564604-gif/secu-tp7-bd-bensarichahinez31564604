<?php
// Configuration de la connexion au SGBD (Slides 80-81)
$host     = "localhost";
$user     = "root";
$password = "";
$dbname   = "db_persons";
$port     = 3306;

// Data Source Name (DSN) (Slide 82)
$dsn = "mysql:host=".$host.";dbname=".$dbname.";port=".$port;

// Création d'une instance de la classe PDO (Slide 82)
$pdo = new PDO($dsn, $user, $password);

// Exécution de la requête et stockage des résultats (Slides 83-84)
$stmt = $pdo->query("SELECT * FROM person");
$rows = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Calcul du total des points
$total = 0;
foreach ($rows as $r) { $total += $r["points"]; }
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Gestion des personnes</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="box">
    <table>
        <tr><th>N°</th><th>Nom</th><th>Prénom</th><th>Points</th></tr>
        <?php
        // Affichage de chaque ligne dans le tableau HTML (Slide 85)
        foreach ($rows as $r) {
            echo "<tr><td>".$r["id"]."</td><td>".$r["nom"]."</td><td>".$r["prenom"]."</td><td>".$r["points"]."</td></tr>";
        }
        ?>
    </table>
    <!-- Pied du tableau : nombre de lignes et total des points -->
    <div class="footer">
        <span><?php echo count($rows); ?> ligne(s)</span>
        <span>Total point(s)= <?php echo $total; ?></span>
    </div>
    <!-- Boutons de navigation vers les formulaires (Slides 90, 97, 102) -->
    <div class="buttons">
        <a class="btn console" href="dataJson.php">Console Tableau</a>
        <a class="btn delete" href="formDelete.php">Supprimer</a>
        <a class="btn update" href="formUpdate.php">Modifier</a>
        <a class="btn add" href="formAdd.php">Ajouter</a>
    </div>
</div>
</body>
</html>