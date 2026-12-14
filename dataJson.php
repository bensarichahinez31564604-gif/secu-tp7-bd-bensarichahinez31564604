<?php
// Connexion PDO (Slides 80-82)
$dsn = "mysql:host=localhost;dbname=db_persons;port=3306";
$pdo = new PDO($dsn, "root", "");

// Lecture de toutes les personnes (Slides 83-84)
$rows = $pdo->query("SELECT * FROM person")->fetchAll(PDO::FETCH_ASSOC);

// Conversion du tableau PHP en JSON
$json = json_encode($rows);
?>
<!DOCTYPE html>
<html>
<head><meta charset="UTF-8"><title>Console Tableau</title><link rel="stylesheet" href="style.css"></head>
<body>
<div class="box">
    <!-- Affichage du JSON dans la page -->
    <pre><?php echo $json; ?></pre>
    <!-- Affichage du tableau dans la console du navigateur (F12) -->
    <script>console.table(<?php echo $json; ?>);</script>
    <!-- Retour vers index.php -->
    <a class="btn console" href="index.php">Retour</a>
</div>
</body>
</html>