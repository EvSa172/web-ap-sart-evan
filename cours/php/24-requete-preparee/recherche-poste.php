<?php
try {
    $pdo = new PDO('mysql:host=db;dbname=esport;charset=utf8mb4', 'root', 'root');
} catch (PDOException $exception) {
    die('Connexion à la base impossible : ' . $exception->getMessage());
}

$joueurs = [];

if (isset($_GET['poste']) && !empty($_GET['poste'])) {
    $posteSaisi = $_GET['poste'];


    $sql = 'SELECT joueur.*
            FROM joueur
            INNER JOIN equipe ON joueur.id_equipe = equipe.id_equipe
            WHERE joueur.poste = :poste';


    $parametres = ['poste' => $posteSaisi];


    if (isset($_GET['pays']) && !empty(trim($_GET['pays']))) {
        $sql .= ' AND equipe.pays = :pays';
        $parametres['pays'] = trim($_GET['pays']);
    }


    $requete = $pdo->prepare($sql);
    $requete->execute($parametres);
    $joueurs = $requete->fetchAll();
}

$lignesTableau = '';

foreach ($joueurs as $joueur) {
    $lignesTableau .= '<tr><td>' . htmlspecialchars($joueur['pseudo']) . '</td><td>' .
        htmlspecialchars($joueur['poste']) . '</td><td>' . $joueur['score_saison'] . '</td></tr>';
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Recherche par poste</title>
</head>
<body>
    <h1>Rechercher par poste</h1>
    <form method="get" action="recherche-poste.php">
        <label for="poste">Poste :</label>
        <input type="text" id="poste" name="poste" value="<?= htmlspecialchars($_GET['poste'] ?? '') ?>">

        <label for="pays">Pays de l'équipe (facultatif) :</label>
        <input type="text" id="pays" name="pays" value="<?= htmlspecialchars($_GET['pays'] ?? '') ?>">

        <button type="submit">Rechercher</button>
    </form>

    <table>
        <thead>
            <tr>
                <th>Pseudo</th>
                <th>Poste</th>
                <th>Score</th>
            </tr>
        </thead>
        <tbody>
            <?php echo $lignesTableau; ?>
        </tbody>
    </table>
</body>
</html>
