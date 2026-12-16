<?php
try {
    $pdo = new PDO('mysql:host=db;dbname=esport;charset=utf8mb4', 'root', 'root');
} catch (PDOException $exception) {
    die('Connexion à la base impossible : ' . $exception->getMessage());
}

$joueurs = $pdo->query('SELECT joueur.id_joueur, joueur.pseudo, joueur.score_saison, equipe.nom AS nom_equipe FROM joueur INNER JOIN equipe ON joueur.id_equipe = equipe.id_equipe ORDER BY joueur.pseudo')->fetchAll();

$lignesTableau = '';

foreach ($joueurs as $joueur) {
    $lignesTableau .= '<tr><td>' . htmlspecialchars($joueur['pseudo']) . '</td><td>' . $joueur['score_saison'] . '</td><td>' . htmlspecialchars($joueur['nom_equipe']) . '</td><td><a href="modifier-joueur.php?id=' . $joueur['id_joueur'] . '">Modifier</a></td><td><a href="supprimer-joueur.php?id=' . $joueur['id_joueur'] . '">Supprimer</a></td></tr>';
}
?>

<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <title>Liste des joueurs</title>
    <link rel="stylesheet" href="../../assets/styles/style.css">
</head>

<body>
    <h1>Joueurs inscrits</h1>
    <table>
        <thead>
            <tr>
                <th>Pseudo</th>
                <th>Score</th>
                <th>Équipe</th>
                <th></th>
                <th></th>
            </tr>
        </thead>
        <tbody>
            <?php echo $lignesTableau; ?>
        </tbody>
    </table>
</body>

</html>
