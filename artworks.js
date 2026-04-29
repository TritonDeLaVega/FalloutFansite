document.addEventListener("DOMContentLoaded", function () {
    const grid = document.getElementById("artworksGrid");
    const toggleBtn = document.getElementById("toggleGrid");
    const gif = toggleBtn.querySelector(".arrow-gif");


    if (!grid || !toggleBtn) {
        console.error("Un ou plusieurs éléments manquent dans le DOM.");
        return;
    }

    const images = [
        "image/Art_raider_armor.jpg",
        "image/personnage.jpg",
        "image/The_Castle.png",
        "image/GlowyGhoul.jpg",
        "image/AtomKids.jpg",
        "image/ConfrerieEnAction.jpg",
        "image/artwork-Fallout_3.jpg",
        "image/wastelands.jpg",
        "image/LandscapeFalloutNukaWorld.jpg",
        "image/WasteLandsRandomFallout4.png",
        "image/ray-lederer-fo4-misc-armor-concept-art.jpg",
        "image/BeaconHill.png",
        "image/Fallout-4-concept-art-IN-01.jpg",
        "image/fallout-4-armour-2560x1440.jpg",
        "image/fallout-4_workshopArmor.jpg",
        "image/Fallout-4-concept-Pampa.jpg",
        "image/LunaireFallout4.jpg",
        "image/IradiedSeas.jpg",
        "image/Fallout4_Concept_RedRocket.jpg",
        "image/PiperConcept.jpg",
        "image/RivetCity.png",
        "image/ParadiseFalls.jpg",
        "image/AtomBombBlasting.jpg",
        "image/Fallout-4-concept-art.jpg",
        "image/RivetCityGates.png",
        "image/LooksLikeTimeSquare.webp",
        "image/InstituteEarlySynthConceptArt.jpg_large",
        "image/ScaphandreEtMerveilleIrradiee.webp",
        "image/RaidersConceptArts.jpg",
        "image/CharactersConceptArts149.jpg",
        "image/prydwen_fallout4_bethesda.jpg",
        "image/Fallout-4-concept-CarriereDePierres.jpg",
        "image/Shiskebab_Ripper_concept_art.jpg",
        "image/ConceptArtEnergeticMuskett.jpg",
        "image/ConceptArtGaussRifle.webp",
        "image/FatBoyConceptArt.webp",
        "image/SuperMutanConcept.jpg",
        "image/LibertyPrimeConcept.jpg",
        "image/T60ArmureAssistee.jpg",
        "image/InstitutBuildBots.jpg",
        "image/FalloutRiverBridge.jpg",
        "image/CaliforniaBrotherhood.webp",
        "image/dogmeat-fallout-4-concept-art.avif",
        "image/InstitutPlantsFarming.jpeg",
        "image/VaultTechSuitN111.jpg"
    ];


    // Ajoute plus d'images si besoin


    // Génère la grid d'images
    images.forEach(src => {
        const img = document.createElement("img");
        img.src = src;
        img.alt = "Artwork Fallout";
        img.classList.add("grid-item");
        grid.appendChild(img);
    });

    // Toggle affichage grid et rotation du gif
    toggleBtn.addEventListener("click", function () {
        grid.classList.toggle("hidden");
        gif.classList.toggle("rotated"); // Ajoute ou retire la classe rotated
    });


});