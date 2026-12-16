<?php
define('DOSSIER_LOGOS', '../../assets/images/logos/');

try {
    $pdo = new PDO('mysql:host=db;dbname=esport;charset=utf8mb4', 'root', 'root');
} catch (PDOException $exception) {
    die('Connexion à la base impossible : ' . $exception->getMessage());
}
$equipesSansLogo = $pdo->query('SELECT id_equipe, nom FROM equipe WHERE logo IS NULL ORDER BY nom')->fetchAll();

$optionsEquipes = '';

foreach ($equipesSansLogo as $equipe) {
    $optionsEquipes .= '<option value="' . $equipe['id_equipe'] . '">' . htmlspecialchars($equipe['nom']) . '</option>';
}
$messageErreur = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $idEquipe = trim($_POST['id_equipe'] ?? '');

    if ($idEquipe === '' || !isset($_FILES['logo']) || $_FILES['logo']['error'] !== UPLOAD_ERR_OK) {
        $messageErreur = 'Choisir une équipe et un fichier valide.';
    } else {
        $nomFichier = $idEquipe . '-' . basename($_FILES['logo']['name']);

        if (move_uploaded_file($_FILES['logo']['tmp_name'], DOSSIER_LOGOS . $nomFichier)) {
            $requete = $pdo->prepare('UPDATE equipe SET logo = :logo WHERE id_equipe = :id_equipe');
            $requete->execute([
                'logo' => $nomFichier,
                'id_equipe' => $idEquipe,
            ]);

            header('Location: ajouter-logo.php');
            exit;
        } else {
            $messageErreur = 'Le dépôt du fichier a échoué.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <title>Ajouter un logo</title>
  <link rel="stylesheet" href="../../assets/styles/style.css">
</head>
<body>
  <h1>Ajouter un logo d'équipe</h1>
  <?php if ($messageErreur !== '') : ?>
    <p><?php echo htmlspecialchars($messageErreur); ?></p>
  <?php endif; ?>
  <form method="post" action="ajouter-logo.php" enctype="multipart/form-data">
    <label for="id_equipe">Équipe :</label>
    <select id="id_equipe" name="id_equipe" required>
      <option value="">— Choisir une équipe —</option>
      <?php echo $optionsEquipes; ?>
    </select>
    <label for="logo">Fichier du logo :</label>
    <input type="file" id="logo" name="logo" accept="image/*" required>
    <button type="submit">Déposer le logo</button>
  </form>
</body>
</html>
