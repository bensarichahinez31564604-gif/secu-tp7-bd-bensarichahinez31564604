<!DOCTYPE html>
<html>
<head><meta charset="UTF-8"><title>Supprimer</title></head>
<body>
    <!-- Formulaire de suppression, envoi en POST vers deletePerson.php (Slide 102) -->
    <form action="deletePerson.php" method="POST">
        <!-- Identifiant de la personne à supprimer (Slide 102) -->
        <p>id: <input type="text" name="valId" id="form_id"></p>
        <input type="submit" value="Supprimer">
    </form>
</body>
</html>