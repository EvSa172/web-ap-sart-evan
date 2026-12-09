<?php
try {
    $pdo = new PDO('mysql:host=db;dbname=esport;charset=utf8mb4', 'root', 'root');
} catch (PDOException $exception) {
    die('Connexion à la base impossible : ' . $exception->getMessage());
}
$joueurs = [];

if (isset($_GET['pseudo']) && !empty($_GET['pseudo'])) {
    $pseudoSaisi = $_GET['pseudo'];
    $requete = $pdo->prepare('SELECT * FROM joueur WHERE pseudo = :pseudo');
    $requete->execute(['pseudo' => $pseudoSaisi]);
    $joueurs = $requete->fetchAll();
}

$lignesTableau = '';

foreach ($joueurs as $joueur) {
    $lignesTableau .= '<tr><td>' . htmlspecialchars($joueur['pseudo']) . '</td><td>' . htmlspecialchars($joueur['poste']) . '</td><td>' . $joueur['score_saison'] . '</td></tr>';
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <title>Recherche d'un joueur</title>
</head>
<body>
  <h1>Rechercher un joueur</h1>
  <form method="get" action="recherche-joueur.php">
    <label for="pseudo">Pseudo :</label>
    <input type="text" id="pseudo" name="pseudo">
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
