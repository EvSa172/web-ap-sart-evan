<?php
if (isset($_GET['pseudo'])) {
    $pseudoJoueur = htmlspecialchars($_GET['pseudo']);
    $message = 'Pseudo demandé : ' . $pseudoJoueur;
} else {
    $message = 'Aucun pseudo demandé pour le moment.';
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <title>Fiche joueur</title>
</head>
<body>
  <h1>Compétition e-sport</h1>
  <p><?php echo $message; ?></p>
  <ul>
    <li><a href="fiche-joueur.php?pseudo=Nyx">Nyx</a></li>
    <li><a href="fiche-joueur.php?pseudo=Ashen">Ashen</a></li>
    <li><a href="fiche-joueur.php?pseudo=Serpent">Serpent</a></li>
  </ul>
</body>
</html>
