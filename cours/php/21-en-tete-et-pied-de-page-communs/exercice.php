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
<?php
$titrePage = "Rejoindre la compétition";
include 'entete.php';
?>
<?php include 'pied.php'; ?>
