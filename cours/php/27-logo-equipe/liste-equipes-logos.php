<?php
require_once __DIR__ . '/ajouter-logo.php';

$equipesAvecLogo = $pdo->query(
    "SELECT nom, logo FROM equipe WHERE logo IS NOT NULL ORDER BY nom"
)->fetchAll(PDO::FETCH_ASSOC);

$equipesSansLogo = $pdo->query(
    "SELECT nom, logo FROM equipe WHERE logo IS NULL ORDER BY nom"
)->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <title>Liste des équipes</title>
    <link rel="stylesheet" href="../../assets/styles/style.css">
</head>

<body>
    <h1>Liste des équipes</h1>

    <button type="button" id="bouton-equipes-avec-logo" data-cible="liste-avec-logo">
        Équipes avec logo
    </button>
    <button type="button" id="bouton-equipes-sans-logo" data-cible="liste-sans-logo">
        Équipes sans logo
    </button>

    <ul id="liste-avec-logo">
        <?php foreach ($equipesAvecLogo as $equipe): ?>
            <li class="equipe">
                <?php
                $nomLogo = basename($equipe['logo']);
                $cheminLogo = __DIR__ . '/../../assets/images/logos/' . $nomLogo;
                if (is_file($cheminLogo)):
                ?>
                    <img class="logo-equipe"
                        src="<?= DOSSIER_LOGOS . htmlspecialchars($nomLogo, ENT_QUOTES, 'UTF-8') ?>"
                        alt="Logo de <?= htmlspecialchars($equipe['nom'], ENT_QUOTES, 'UTF-8') ?>">
                <?php endif; ?>
                <span><?= htmlspecialchars($equipe['nom'], ENT_QUOTES, 'UTF-8') ?></span>
            </li>
        <?php endforeach; ?>
    </ul>

    <ul id="liste-sans-logo">
        <?php foreach ($equipesSansLogo as $equipe): ?>
            <li class="equipe">
                <span><?= htmlspecialchars($equipe['nom'], ENT_QUOTES, 'UTF-8') ?></span>
            </li>
        <?php endforeach; ?>
    </ul>

    <script>
        const boutonsEquipes = document.querySelectorAll('[data-cible]');

        boutonsEquipes.forEach(function (bouton) {
            bouton.addEventListener('click', function () {
                const listeSelectionnee = document.querySelector('#' + bouton.dataset.cible);

                document.querySelectorAll('ul[id^="liste-"]').forEach(function (liste) {
                    liste.classList.add('cachee');
                });

                listeSelectionnee.classList.remove('cachee');
            });
        });
    </script>
</body>

</html>
