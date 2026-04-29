document.addEventListener("DOMContentLoaded", function() {
    const container = document.querySelector(".particles-container");
    const headerImage = document.querySelector("header img");

    if (!container || !headerImage) {
        console.error("Erreur : conteneur des particules ou image introuvable.");
        return;
    }

    function updateContainerSize() {
        container.style.height = `${headerImage.clientHeight}px`;
    }

    function createParticle() {
        const particle = document.createElement("div");
        particle.classList.add("particle");

        // Taille entre 2px et 5px
        const size = Math.random() * 3 + 2;
        particle.style.width = `${size}px`;
        particle.style.height = `${size}px`;

        // Position aléatoire
        particle.style.left = `${Math.random() * 100}%`;

        // **Assigner une vitesse FIXE à chaque particule**
        const fallDuration = 30; // Très lent (ajuste si besoin)
        particle.style.animation = `fall ${fallDuration}s linear forwards`;

        container.appendChild(particle);

        // Supprimer après la chute
        setTimeout(() => {
            particle.remove();
        }, fallDuration * 1000);
    }

    updateContainerSize();
    window.addEventListener("resize", updateContainerSize);

    // Générer une particule toutes les 600 ms
    setInterval(createParticle, 600);
});
