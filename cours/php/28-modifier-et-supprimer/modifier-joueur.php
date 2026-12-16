<?php
try {
    $pdo = new PDO('mysql:host=db;dbname=esport;charset=utf8mb4', 'root', 'root');
} catch (PDOException $exception) {
    die('Connexion à la base impossible :' . $exception->getMessage());
}

$idJoueur = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
$messageErreur = '';

if ($idJoueur === false || $idJoueur === null) {
    die('Identifiant de joueur invalide.');
}

$requeteJoueur = $pdo->prepare('SELECT * FROM joueur WHERE id_joueur = :id_joueur');
$requeteJoueur->execute(['id_joueur' => $idJoueur]);
$joueur = $requeteJoueur->fetch();

if ($joueur === false) {
    die('Aucun joueur ne corrrespond à cet identifiant.');
}

$equipes = $pdo->query('SELECT id_equipe, nom FROM equipe ORDER BY nom')->fetchAll();
$idEquipeActuelle = (string) $joueur['id_equipe'];
$idEquipeSelectionnee = $idEquipeActuelle;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $pseudo = trim($_POST['pseudo'] ?? '');
    $scoreSaison = trim($_POST['score_saison'] ?? '');
    $idEquipe = trim($_POST['id_equipe'] ?? '');
    $idsEquipes = array_map('strval', array_column($equipes, 'id_equipe'));

    if (in_array($idEquipe, $idsEquipes, true)) {
        $idEquipeSelectionnee = $idEquipe;
    }

    if ($pseudo === '' || $scoreSaison === '') {
        $messageErreur = 'Tous les champs sont obligatoires.';
    } elseif (!in_array($idEquipe, $idsEquipes, true)) {
        $messageErreur = 'Choisir une équipe valide.';
    } else {
        $requeteModification = $pdo->prepare('UPDATE joueur SET pseudo = :pseudo, score_saison = :score_saison, id_equipe = :id_equipe WHERE id_joueur = :id_joueur');
        $requeteModification->execute([
            'pseudo' => $pseudo,
            'score_saison' => $scoreSaison,
            'id_equipe' => $idEquipe,
            'id_joueur' => $idJoueur,
        ]);

        header('Location: liste-joueurs.php');
        exit;
    }
}

?>

<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <title>Modifier un joueur</title>
    <link rel="stylesheet" href="../../assets/styles/style.css">
</head>

<body>
    <h1>Modifier un joueur</h1>
    <?php if ($messageErreur !== '') : ?>
        <p><?php echo htmlspecialchars($messageErreur); ?></p>
    <?php endif; ?>
    <form method="post" action="modifier-joueur.php?id=<?php echo htmlspecialchars((string) $idJoueur, ENT_QUOTES, 'UTF-8'); ?>">
        <label for="pseudo">Pseudo :</label>

        <input type="text" id="pseudo" name="pseudo" value="<?php echo htmlspecialchars((string) $joueur['pseudo'], ENT_QUOTES, 'UTF-8'); ?>" required>
        <label for="score_saison">Score de la saison :</label>

        <input type="number" id="score_saison" name="score_saison" value="<?php echo htmlspecialchars((string) $joueur['score_saison'], ENT_QUOTES, 'UTF-8'); ?>" min="0" required>
        <label for="id_equipe">Équipe :</label>

        <select id="id_equipe" name="id_equipe" required>
            <?php foreach ($equipes as $equipe): ?>

                <option value="<?php echo htmlspecialchars((string) $equipe['id_equipe'], ENT_QUOTES, 'UTF-8'); ?>"
                    <?php echo (string) $equipe['id_equipe'] === $idEquipeSelectionnee ? 'selected' : ''; ?>>
                    <?php echo htmlspecialchars($equipe['nom'], ENT_QUOTES, 'UTF-8'); ?>
                </option>
            <?php endforeach; ?>
        </select>
        <button type="submit">Enregistrer les modifications</button>
    </form>
</body>

</html>
