<?php
if (isset($_POST['pseudo']) && !empty($_POST['pseudo'])) {
    $pseudoSaisi = htmlspecialchars($_POST['pseudo']);
    $messageAccueil = '<p>Bienvenue, ' . $pseudoSaisi . ' !</p>';
} else {
    $messageAccueil = '';
}
?>
<?php
if (isset($_POST['pseudo']) && !empty($_POST['pseudo'])) {
    $pseudoSaisi = htmlspecialchars($_POST['pseudo']);
    $messageAccueil = '<p>Bienvenue, ' . $pseudoSaisi . ' !</p>';
} else {
    $messageAccueil = '';
}

$titrePage = 'Inscription';
include 'entete.php';
?>
  <h1>Rejoindre la compétition</h1>
  <?php echo $messageAccueil; ?>
  <form method="post" action="inscription.php">
    <label for="pseudo">Choisir un pseudo :</label>
    <input type="text" id="pseudo" name="pseudo" required>
    <button type="submit">Valider</button>
  </form>
<?php include 'pied.php'; ?>
