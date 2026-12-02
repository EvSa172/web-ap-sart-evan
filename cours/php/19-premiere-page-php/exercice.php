<?php
// Fourni : informations sur un joueur de l'équipe Blue Horizon
$prenomJoueur = "Quill";
$scoreSaison = 3001;
$nombreDeMatchs = 25;
$scoreMoyen = $scoreSaison / $nombreDeMatchs;
?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <title>Compétition e-sport</title>
</head>
<body>
  <h1>Score du joueur</h1>
  <p>Pseudo : <?php echo $prenomJoueur; ?></p>
  <p>Score moyen par match : <?php echo $scoreMoyen; ?></p>
  <?php
  if ($scoreSaison > 3000) {
    echo "<p>Saison au-dessus de la moyenne</p>";
  } else {
    echo "<p>Saison en dessous de la moyenne</p>";
  }
  ?>
</body>
</html>
