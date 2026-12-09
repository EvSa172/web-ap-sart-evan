<?php
if (isset($_GET['pseudo'])) {
    $pseudoJoueur = htmlspecialchars($_GET['pseudo']);
    $message = 'Pseudo demandé : ' . $pseudoJoueur;
} else {
    $message = 'Aucun pseudo demandé pour le moment.';
}
?>
<?php
if (isset($_GET['pseudo'])) {
    $pseudoJoueur = htmlspecialchars($_GET['pseudo']);
    $message = 'Pseudo demandé : ' . $pseudoJoueur;
} else {
    $message = 'Aucun pseudo demandé pour le moment.';
}

$titrePage = 'Fiche joueur';
include 'entete.php';
?>
  <h1>Fiche du joueur</h1>
  <p><?php echo $message; ?></p>
<?php include 'pied.php'; ?>
