<!DOCTYPE html>
<html>
<head><meta charset="UTF-8"><title>Ajouter</title></head>
<body>
    <! Formulaire d'insertion, envoi en POST vers addPerson.php (Slides 90-91)>
    <form action="addPerson.php" method="POST">
        <! Champ nom (Slide 90) >
        <p>Nom: <input type="text" name="valNom" id="form_nom"></p>
        <!-- Champ prénom (Slide 90) -->
        <p>Prénom: <input type="text" name="valPrenom" id="form_prenom"></p>
        <! Champ points (Slide 90) >
        <p>Points: <input type="text" name="valPoints" id="form_points"></p>
        <! Bouton d'envoi (Slide 91) >
        <input type="submit" value="Insérer">
    </form>
</body>
</html>