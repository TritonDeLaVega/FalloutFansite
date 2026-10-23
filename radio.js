// Fonction pour démarrer et arrêter la radio
let player = null;
const radioButton = document.getElementById("radio-button");
const radioContainer = document.getElementById("radio-container");

radioButton.addEventListener("click", function () {
    if (player === null) {
        // Créer et insérer l'iframe pour la barre de lecture
        player = document.createElement("iframe");
        player.setAttribute("src", "https://archive.org/embed/fallout-3-galaxy-news-radio");
        player.setAttribute("width", "500");
        player.setAttribute("height", "60");
        player.setAttribute("frameborder", "0");
        player.setAttribute("id", "radio-player"); // ID pour référence future
        radioContainer.appendChild(player);

        // Activer la vibration lorsque la lecture commence
        player.addEventListener("load", function () {
            setTimeout(() => {
                radioButton.classList.add("vibration");
            }, 1000); // Déclenchement après le chargement
        });
    } else {
        // Supprimer la barre de lecture (iframe)
        player.remove();
        player = null;

        // Désactiver l'animation
        radioButton.classList.remove("vibration");
    }
});