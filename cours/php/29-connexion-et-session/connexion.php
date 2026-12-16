<?php
session_start();

try {
    $pdo = new PDO('mysql:host=db;dbname=esport;charset=utf8mb4', 'root', 'root');
} catch (PDOException $exception) {
    die('Connexion à la base impossible : ' . $exception->getMessage());
}

$messageErreur = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $identifiant = trim($_POST['identifiant'] ?? '');
    $motDePasse = trim($_POST['mot_de_passe'] ?? '');

    if ($identifiant === '' || $motDePasse === '') {
        $messageErreur = 'Identifiant et mot de passe sont tous les deux obligatoires.';
    } else {
        $requeteUtilisateur = $pdo->prepare('SELECT * FROM utilisateur WHERE identifiant = :identifiant');
        $requeteUtilisateur->execute(['identifiant' => $identifiant]);
        $utilisateur = $requeteUtilisateur->fetch();

        if ($utilisateur !== false && password_verify($motDePasse, $utilisateur['mot_de_passe'])) {
            $_SESSION['id_utilisateur'] = $utilisateur['id_utilisateur'];
            $_SESSION['nom_affiche'] = $utilisateur['nom_affiche'];
            header('Location: liste-joueurs.php');
            exit;
        } else {
            $messageErreur = 'Identifiant ou mot de passe incorrect.';
        }
    }
}

$titrePage = 'Connexion';

include 'entete.php';
?>
<DOCTYPE html>
    <html lang="fr">
    <meta charset="UTF-8">

    <h1>Connexion</h1>
    <?php if ($messageErreur !== '') { ?>
        <p class="message message-erreur"><?php echo htmlspecialchars($messageErreur); ?></p>
    <?php } ?>
    <form method="post" action="connexion.php">
        <label for="identifiant">Identifiant :</label>
        <input type="text" id="identifiant" name="identifiant" required>
        <label for="mot_de_passe">Mot de passe :</label>
        <input type="password" id="mot_de_passe" name="mot_de_passe" required>
        <button type="submit">Se connecter</button>
    </form>
    <?php include 'pied.php'; ?>
