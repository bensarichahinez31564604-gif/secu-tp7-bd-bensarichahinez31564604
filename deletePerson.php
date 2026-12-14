<?php
// Récupérer l'identifiant envoyé par le formulaire (Slide 103)
$id = $_POST["valId"];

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

// Construire la requête paramétrée de suppression (Slide 103)
$stmt = $pdo->prepare("DELETE FROM person WHERE id=:id");

// Exécution de la requête (Slide 103)
$stmt->execute(["id"=>$id]);

// Redirection vers persons.php (Slide 93)
header("Location: persons.php");
exit;
?>