<?php
try {
    $pdo = new PDO('mysql:host=db;dbname=esport;charset=utf8mb4', 'root', 'root');
} catch (PDOException $exception) {
    die('Connexion à la base impossible : ' . $exception->getMessage());
}
$equipes = $pdo->query('SELECT id_equipe, nom FROM equipe ORDER BY nom')->fetchAll();

$optionsEquipes = '';

foreach ($equipes as $equipe) {
    $optionsEquipes .= '<option value="' . $equipe['id_equipe'] . '">' . htmlspecialchars($equipe['nom']) . '</option>';
}
$messageErreur = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $pseudo = trim($_POST['pseudo'] ?? '');
    $nom = trim($_POST['nom'] ?? '');
    $prenom = trim($_POST['prenom'] ?? '');
    $dateNaissance = trim($_POST['date_naissance'] ?? '');
    $poste = trim($_POST['poste'] ?? '');
    $dateArrivee = trim($_POST['date_arrivee'] ?? '');
    $idEquipe = trim($_POST['id_equipe'] ?? '');

    if ($pseudo === '' || $nom === '' || $prenom === '' || $dateNaissance === '' || $poste === '' || $dateArrivee === '' || $idEquipe === '') {
        $messageErreur = 'Tous les champs sont obligatoires.';
    } else {
        try {
            $requete = $pdo->prepare('INSERT INTO joueur (pseudo, nom, prenom, date_naissance, poste, date_arrivee, id_equipe) VALUES (:pseudo, :nom, :prenom, :date_naissance, :poste, :date_arrivee, :id_equipe)');
            $requete->execute([
                'pseudo' => $pseudo,
                'nom' => $nom,
                'prenom' => $prenom,
                'date_naissance' => $dateNaissance,
                'poste' => $poste,
                'date_arrivee' => $dateArrivee,
                'id_equipe' => $idEquipe,
            ]);

            header('Location: liste-joueurs.php?ajout=ok');
            exit;
        } catch (PDOException $exception) {
            $messageErreur = 'Ce pseudo est déjà utilisé par un autre joueur.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <title>Ajouter un joueur</title>
  <link rel="stylesheet" href="../../assets/styles/style.css">
</head>
<body>
  <h1>Ajouter un joueur</h1>
  <?php if ($messageErreur !== '') : ?>
    <p><?php echo htmlspecialchars($messageErreur); ?></p>
  <?php endif; ?>
  <form method="post" action="ajouter-joueur.php">
    <label for="pseudo">Pseudo :</label>
    <input type="text" id="pseudo" name="pseudo" placeholder="Ex. Talon" required>
    <label for="nom">Nom :</label>
    <input type="text" id="nom" name="nom" required>
    <label for="prenom">Prénom :</label>
    <input type="text" id="prenom" name="prenom" required>
    <label for="date_naissance">Date de naissance :</label>
    <input type="date" id="date_naissance" name="date_naissance" required>
    <label for="poste">Poste :</label>
    <input type="text" id="poste" name="poste" required>
    <label for="date_arrivee">Date d'arrivée dans l'équipe :</label>
    <input type="date" id="date_arrivee" name="date_arrivee" required>
    <label for="id_equipe">Équipe :</label>
    <select id="id_equipe" name="id_equipe" required>
      <option value="">— Choisir une équipe —</option>
      <?php echo $optionsEquipes; ?>
    </select>
    <button type="submit">Ajouter</button>
  </form>
</body>
</html>
