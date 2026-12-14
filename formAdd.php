<?php
// Récupérer les valeurs du formulaire (Slide 92)
$nom    = $_POST["valNom"];
$prenom = $_POST["valPrenom"];
$points = $_POST["valPoints"];

// Configuration de la conexion au SGBD (Slides 80-81, 92)
$host     = "localhost";
$user     = "root";
$password = "";
$dbname   = "db_persons";
$port     = 3306;

// Data Source name (DSN) (Slide 92)
$dsn = "mysql:host=".$host.";dbname=".$dbname.";port=".$port;

// Création d'une instance de la classe PDO (Slide 92)
$pdo = new PDO($dsn, $user, $password);

// Construire la requête paramétrée (Slide 92)
$sql  = "INSERT INTO person (nom, prenom, points) VALUES (:nom, :prenom, :points)";
$stmt = $pdo->prepare($sql);

// Exécution de la requête (Slide 92)
$stmt->execute(["nom"=>$nom, "prenom"=>$prenom, "points"=>$points]);

// Redirection vers persons.php après l'insertion (Slide 93)
header("Location: persons.php");
exit;
?>