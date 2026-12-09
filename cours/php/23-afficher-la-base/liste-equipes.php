<?php
try {
    $pdo = new PDO('mysql:host=db;dbname=esport;charset=utf8mb4', 'root', 'root');
} catch (PDOException $exception) {
    die('Connexion à la base impossible : ' . $exception->getMessage());
}

$requete = $pdo->query('SELECT * FROM equipe ORDER BY annee_creation ASC');
$equipes = $requete->fetchAll();
?>

<table>
    <thead>
        <tr>
            <th>Nom</th>
            <th>Pays</th>
            <th>Année de création</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($equipes as $equipe) : ?>
            <tr>
                <td><?= htmlspecialchars($equipe['nom']) ?></td>
                <td><?= htmlspecialchars($equipe['pays']) ?></td>
                <td><?= $equipe['annee_creation'] ?></td>
            </tr>
        <?php endforeach; ?>
    </tbody>
</table>
