<?php
$prenomJoueur = "Nyx";
$scoreSaison = 4820;
$nombreDeMatchs = 12;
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
</body>
</html>
