<?php
if (isset($_POST['pseudo']) && !empty($_POST['pseudo'])
    && isset($_POST['equipe']) && !empty($_POST['equipe'])) {
    $pseudoSaisi = htmlspecialchars($_POST['pseudo']);
    $equipeSaisie = htmlspecialchars($_POST['equipe']);
    $messageAccueil = "<p>Bienvenue, $pseudoSaisi, membre de l'équipe $equipeSaisie !</p>";
} else {
    $messageAccueil = '';
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <title>Exercice</title>
</head>
<body>
  <h1>Rejoindre la compétition</h1>
  <?php echo $messageAccueil; ?>
  <form method="post" action="exercice.php">
    <label for="equipe">Nom de l'équipe :</label>
    <input type="text" id="equipe" name="equipe" required>
    <label for="pseudo">Choisir un pseudo :</label>
    <input type="text" id="pseudo" name="pseudo" required>
    <button type="submit">Valider</button>
  </form>
</body>
</html>
