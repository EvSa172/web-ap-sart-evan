// Effectif de l'équipe Blue Horizon
const joueurs = [
    { pseudo: "Maple", poste: "Support", scoreSaison: 2510 },
    { pseudo: "Quill", poste: "Initiateur", scoreSaison: 1870 },
    { pseudo: "Frostbyte", poste: "Duelliste", scoreSaison: 3620 },
];
let lignes = "";

for (const joueur of joueurs) {
    lignes += `<tr>
        <td>${joueur.pseudo}</td>
        <td>${joueur.poste}</td>
        <td>${joueur.scoreSaison}</td>
    </tr>`;
}

document.querySelector("#corps-tableau").innerHTML = lignes;
