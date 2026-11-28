// Effectif de l'équipe Silent Vipers
const joueurs = [
    { pseudo: "Serpent", poste: "Duelliste", scoreSaison: 6140 },
    { pseudo: "Onyx", poste: "Controleur", scoreSaison: 4470 },
    { pseudo: "Whisper", poste: "Sentinelle", scoreSaison: 3890 },
    { pseudo: "Tempest", poste: "Initiateur", scoreSaison: 5030 },
];

const champRecherche = document.querySelector("#champ-recherche");
const corpsTableau = document.querySelector("#corps-tableau");

function afficherJoueurs(listeJoueurs) {
    let lignesTableau = "";

    for (const joueur of listeJoueurs) {
        lignesTableau += "<tr><td>" + joueur.pseudo + "</td><td>" + joueur.poste + "</td><td>" + joueur.scoreSaison + "</td></tr>";
    }

    corpsTableau.innerHTML = lignesTableau;
}

afficherJoueurs(joueurs);

champRecherche.addEventListener("input", function () {
    const recherche = champRecherche.value.toLowerCase();

    const joueursFiltres = joueurs.filter(function (joueur) {
        return joueur.pseudo.toLowerCase().includes(recherche);
    });

    afficherJoueurs(joueursFiltres);
});
