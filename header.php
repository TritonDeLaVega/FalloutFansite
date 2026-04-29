<head>
    <link rel="stylesheet" href="radioactive.css">
    <script defer src="radioactive.js"></script> <!-- Ajout du script JS -->
</head>

<header>
    <a href="index.php" class="animated-link">
        <img src="image/Les-irradies.png" alt="Bannière du site">
        <div class="particles-container"></div> <!-- Conteneur des particules -->
    </a>
</header>


<script>
    // Générer des particules de poussière
    function createParticles() {
        const container = document.querySelector('.particles-container');
        const numberOfParticles = 100; // Le nombre de particules à afficher

        for (let i = 0; i < numberOfParticles; i++) {
            const particle = document.createElement('div');
            particle.classList.add('particle');

            // Positionner les particules de façon aléatoire dans le conteneur
            particle.style.left = `${Math.random() * 100}%`;
            particle.style.animationDuration = `${Math.random() * 2 + 2}s`; // Durée aléatoire de la chute

            container.appendChild(particle);
        }
    }

    // Lancer la création des particules quand la page est chargée
    window.addEventListener('load', createParticles);
    document.addEventListener("DOMContentLoaded", function() {
        const container = document.querySelector(".particles-container");
        console.log(container); // Vérifie si le conteneur est bien trouvé
    });
</script>