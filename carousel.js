// Le Carousel
document.addEventListener('DOMContentLoaded', () => {
    const carousel = document.querySelector('.shop-carousel');
    const prevBtn = document.querySelector('.prev-button');
    const nextBtn = document.querySelector('.next-button');
    let items = document.querySelectorAll('.carousel-item');

    if (!carousel || !prevBtn || !nextBtn || items.length === 0) {
        console.error('Erreur : Les éléments nécessaires pour le carrousel ne sont pas tous présents.');
        return;
    }

    const realItemCount = items.length;
    
    // Dupliquer les items au début et à la fin pour la boucle infinie
    items.forEach(item => {
        const cloneBefore = item.cloneNode(true);
        carousel.insertBefore(cloneBefore, carousel.firstChild);
    });
    
    items.forEach(item => {
        const cloneAfter = item.cloneNode(true);
        carousel.appendChild(cloneAfter);
    });
    
    // Remettre à jour la liste des items
    items = document.querySelectorAll('.carousel-item');
    
    // Commencer au premier item "réel" (après les clones du début)
    let currentIndex = realItemCount;
    
    // Réattacher les event listeners aux images clonées
    function attachZoomListeners() {
        const zoomableImages = carousel.querySelectorAll('.zoomable-image');
        zoomableImages.forEach(img => {
            img.removeEventListener('click', handleZoom);
            img.addEventListener('click', handleZoom);
        });
    }
    
    function handleZoom() {
        this.parentElement.classList.toggle('zoomed-in');
    }

    function updateCarousel(hasTransition = true) {
        const itemWidth = items[0].offsetWidth;
        carousel.style.transition = hasTransition ? 'transform 0.5s ease-in-out' : 'none';
        carousel.style.transform = `translateX(-${currentIndex * itemWidth}px)`;
    }

    function moveToNext() {
        currentIndex++;
        updateCarousel(true);
        
        // Après la transition, si on est sur un clone, retourner silencieusement au début
        setTimeout(() => {
            if (currentIndex >= items.length - realItemCount) {
                currentIndex = realItemCount;
                updateCarousel(false);
            }
        }, 500);
    }

    function moveToPrev() {
        currentIndex--;
        updateCarousel(true);
        
        // Après la transition, si on est sur un clone du début, retourner silencieusement à la fin
        setTimeout(() => {
            if (currentIndex < realItemCount) {
                currentIndex = items.length - 2 * realItemCount;
                updateCarousel(false);
            }
        }, 500);
    }

    prevBtn.addEventListener('click', moveToPrev);
    nextBtn.addEventListener('click', moveToNext);
    window.addEventListener('resize', () => updateCarousel(false));

    // Code du zoom
    attachZoomListeners();

    updateCarousel(false);
});