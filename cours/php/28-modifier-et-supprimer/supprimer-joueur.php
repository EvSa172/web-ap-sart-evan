<?php
try {
    $pdo = new PDO('mysql:host=db;dbname=esport;charset=utf8mb4', 'root', 'root');
} catch (PDOException $exception) {
    die('Connexion à la base impossible :' . $exception->getMessage());
}

$idJoueur = trim($_GET['id'] ?? '');

$requeteJoueur = $pdo->prepare('SELECT * FROM joueur WHERE id_joueur = :id_joueur');
$requeteJoueur->execute(['id_joueur' => $idJoueur]);
$joueur = $requeteJoueur->fetch();

if ($joueur === false) {
    die('Aucun joueur ne correspond à cet identifiant.');
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $requeteSuppression = $pdo->prepare('DELETE FROM joueur WHERE id_joueur = :id_joueur');
    $requeteSuppression->execute(['id_joueur' => $idJoueur]);

    header('Location: liste-joueurs.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="fr">
<meta charset="UTF-8">
<title>Supprimer un joueur</title>
<link rel="stylesheet" href="../../assets/styles/style.css">

<body>
    <h1>Supprimer un joueur</h1>
    <p>Êtes-vous sûr de vouloir supprimer le joueur <strong><?php echo htmlspecialchars($joueur['pseudo']); ?></strong> ?</p>
    <form method="post" action="supprimer-joueur.php?id=<?php echo htmlspecialchars($idJoueur, ENT_QUOTES, 'UTF-8'); ?>">
        <button type="submit">Oui, supprimer</button>
        <a href="liste-joueurs.php">Annuler</a>
    </form>
</body>

</html>
