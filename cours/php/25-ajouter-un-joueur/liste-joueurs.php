<?php
try {
    $pdo = new PDO('mysql:host=db;dbname=esport;charset=utf8mb4', 'root', 'root');
} catch (PDOException $exception) {
    die('Connexion à la base impossible : ' . $exception->getMessage());
}

$messageConfirmation = '';
if (isset($_GET['ajout']) && $_GET['ajout'] === 'ok') {
    $messageConfirmation = '<p>Le joueur a bien été ajouté !</p>';
}

$joueurs = $pdo->query('SELECT joueur.pseudo, joueur.poste, equipe.nom AS nom_equipe FROM joueur INNER JOIN equipe ON joueur.id_equipe = equipe.id_equipe ORDER BY joueur.pseudo')->fetchAll();

$lignesTableau = '';

foreach ($joueurs as $joueur) {
    $lignesTableau .= '<tr><td>' . htmlspecialchars($joueur['pseudo']) . '</td><td>' . htmlspecialchars($joueur['poste']) . '</td><td>' . htmlspecialchars($joueur['nom_equipe']) . '</td></tr>';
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
    <?php echo $messageConfirmation; ?>
    <p><a href="ajouter-joueur.php">Ajouter un joueur</a></p>
    <table>
        <thead>
            <tr>
                <th>Pseudo</th>
                <th>Poste</th>
                <th>Équipe</th>
            </tr>
        </thead>
        <tbody>
            <?php echo $lignesTableau; ?>
        </tbody>
    </table>
</body>
</html>
