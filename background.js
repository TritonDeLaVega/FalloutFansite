// === CHANGER L'IMAGE DE FOND ALÉATOIREMENT ===
const images = [
    "image/character-in-armor-fallout-4-4k-srew3zizx0spsmq1.jpg",
    "image/fallout-4-4k-man-with-SSA.jpg",
    "image/Fallout-76-3840x2160.jpg",
    "image/111WithDogmeat.jpg",
    "image/AssistArmour.jpg",
    "image/Brotherhood.jpg",
    "image/fallout-4-2016-3840x2160.jpg",
    "image/fallout-new-vega-4k-c6-3840x2160.jpg",
    "image/fallout-boy-minimalism-3840x2160.jpg",
    "image/fallout-4-anniversary-edition-av-3840x2160.jpg",
    "image/fallout-4-far-harbor-image-3840x2160.jpg",
    "image/fallout-4-game-2019-j2-3840x2160.jpg",
    "image/fallout-4-logo-5k-jb-3840x2160.jpg",
    "image/fallout-4-minimalist-0b-3840x2160.jpg",
    "image/fallout-boy-minimalism-3840x2160.jpg",
    "image/fallout-hd-3840x2160.jpg",
    "image/LoneRaider.jpg",
];

let currentImageIndex = 0; // Index pour afficher les images à tour de rôle

function changeBackground() {
    const newImage = images[currentImageIndex];
    
    // Créer un overlay temporaire pour la transition en douceur
    const overlay = document.createElement('div');
    overlay.style.position = 'fixed';
    overlay.style.top = '0';
    overlay.style.left = '0';
    overlay.style.width = '100%';
    overlay.style.height = '100%';
    overlay.style.backgroundImage = `url(${newImage})`;
    overlay.style.backgroundSize = 'cover';
    overlay.style.backgroundColor = '#1a1a1a';
    overlay.style.backgroundPosition = 'center';
    overlay.style.backgroundAttachment = 'scroll';
    overlay.style.opacity = '0';
    overlay.style.transition = 'opacity 4s ease-in-out';
    overlay.style.pointerEvents = 'none';
    overlay.style.zIndex = '-1';
    
    document.body.appendChild(overlay);
    
    // Déclencher la transition
    setTimeout(() => {
        overlay.style.opacity = '1';
    }, 10);
    
    // Après 4 secondes, appliquer au body et nettoyer
    setTimeout(() => {
        document.body.style.backgroundImage = `url(${newImage})`;
        document.body.style.backgroundSize = 'cover';
        document.body.style.backgroundColor = '#1a1a1a';
        document.body.style.backgroundPosition = 'center';
        document.body.style.backgroundAttachment = 'scroll';
        overlay.remove();
    }, 4010);
    
    // Passer à l'image suivante pour la prochaine fois
    currentImageIndex = (currentImageIndex + 1) % images.length;
}

// Changer l'image de fond toutes les 10 secondes
setInterval(changeBackground, 10000);

// Changer l'image de fond au chargement de la page
window.addEventListener("load", changeBackground);

// Appel initial pour avoir une image au chargement immédiat
changeBackground();
