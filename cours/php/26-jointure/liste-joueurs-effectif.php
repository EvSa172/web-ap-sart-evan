<?php
try {
    $pdo = new PDO('mysql:host=db;dbname=esport;charset=utf8mb4', 'root', 'root');
} catch (PDOException $exception) {
    die('Connexion à la base impossible : ' . $exception->getMessage());
}

$equipes = $pdo->query('
    SELECT equipe.nom, COUNT(joueur.id_joueur) AS nb_joueurs
    FROM equipe
    LEFT JOIN joueur ON equipe.id_equipe = joueur.id_equipe
    GROUP BY equipe.id_equipe, equipe.nom
    ORDER BY equipe.nom
')->fetchAll();

$lignesTableau = '';

foreach ($equipes as $equipe) {
    $lignesTableau .= '<tr><td>' . htmlspecialchars($equipe['nom']) . '</td><td>' . htmlspecialchars($equipe['nb_joueurs']) . '</td></tr>';
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Effectif des équipes</title>
    <link rel="stylesheet" href="../../assets/styles/style.css">
</head>
<body>
    <h1>Effectif par équipe</h1>
    <table>
        <thead>
            <tr>
                <th>Équipe</th>
                <th>Nombre de joueurs</th>
            </tr>
        </thead>
        <tbody>
            <?php echo $lignesTableau; ?>
        </tbody>
    </table>
</body>
</html>
