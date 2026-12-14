<?php
// Récupérer les valeurs du formulaire (Slide 98)
$id     = $_POST["valId"];
$nom    = $_POST["valNom"];
$prenom = $_POST["valPrenom"];
$points = $_POST["valPoints"];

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

// Construire la requête paramétrée de mise à jour (Slides 98-99)
$sql  = "UPDATE person SET nom=:nom, prenom=:prenom, points=:points WHERE id=:id";
$stmt = $pdo->prepare($sql);

// Exécution de la requête (Slide 99)
$stmt->execute(["nom"=>$nom, "prenom"=>$prenom, "points"=>$points, "id"=>$id]);

// Redirection vers persons.php (Slide 93)
header("Location: persons.php");
exit;
?>
