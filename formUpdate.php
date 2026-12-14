<!DOCTYPE html>
<html>
<head><meta charset="UTF-8"><title>Modifier</title></head>
<body>
    <!-- Formulaire de mise à jour, envoi en POST vers updatePerson.php (Slide 97) -->
    <form action="updatePerson.php" method="POST">
        <!-- Identifiant de la personne à modifier (Slide 97) -->
        <p>id: <input type="text" name="valId" id="form_id"></p>
        <!-- Nouveau nom (Slide 97) -->
        <p>Nom: <input type="text" name="valNom" id="form_nom"></p>
        <!-- Nouveau prénom (Slide 97) -->
        <p>Prénom: <input type="text" name="valPrenom" id="form_prenom"></p>
        <!-- Nouveaux points (Slide 97) -->
        <p>Points: <input type="text" name="valPoints" id="form_points"></p>
        <input type="submit" value="Edit">
    </form>
</body>
</html>