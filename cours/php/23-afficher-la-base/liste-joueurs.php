<?php
try {
    $pdo = new PDO('mysql:host=db;dbname=esport;charset=utf8mb4', 'root', 'root');
} catch (PDOException $exception) {
    die('Connexion à la base impossible : ' . $exception->getMessage());
}
$joueurs = $pdo->query('SELECT * FROM joueur')->fetchAll();
$lignesTableau = '';

foreach ($joueurs as $joueur) {
    $lignesTableau .= '<tr><td>' . htmlspecialchars($joueur['pseudo']) . '</td><td>' . htmlspecialchars($joueur['poste']) . '</td><td>' . $joueur['score_saison'] . '</td></tr>';
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <title>Effectif complet</title>
</head>
<body>
  <h1>Effectif complet de la compétition</h1>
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
