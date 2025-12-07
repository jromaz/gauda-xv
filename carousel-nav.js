// Initialize carousel dots
initCarouselDots();
});
lightboxModal?.addEventListener('click', (e) => { if (e.target === lightboxModal) closeLightbox(); });

/* ===========================
   CAROUSEL NAVIGATION
=========================== */
function scrollCarousel(direction) {
    const track = document.getElementById('carouselTrack');
    if (!track) return;

    const itemWidth = track.querySelector('.carousel-item')?.offsetWidth || 320;
    const gap = 16;
    const scrollAmount = (itemWidth + gap) * direction;

    track.scrollBy({
        left: scrollAmount,
        behavior: 'smooth'
    });
}

function initCarouselDots() {
    const track = document.getElementById('carouselTrack');
    const dotsContainer = document.getElementById('carouselDots');
    if (!track || !dotsContainer) return;

    const items = track.querySelectorAll('.carousel-item');

    // Create dots
    items.forEach((_, index) => {
        const dot = document.createElement('button');
        dot.className = 'carousel-dot';
        dot.setAttribute('aria-label', `Ir a foto ${index + 1}`);
        dot.onclick = () => scrollToItem(index);
        dotsContainer.appendChild(dot);
    });

    // Update active dot on scroll
    track.addEventListener('scroll', updateActiveDot);
    updateActiveDot(); // Initial update
}

function scrollToItem(index) {
    const track = document.getElementById('carouselTrack');
    if (!track) return;

    const items = track.querySelectorAll('.carousel-item');
    const item = items[index];
    if (!item) return;

    track.scrollTo({
        left: item.offsetLeft - 4,
        behavior: 'smooth'
    });
}

function updateActiveDot() {
    const track = document.getElementById('carouselTrack');
    const dotsContainer = document.getElementById('carouselDots');
    if (!track || !dotsContainer) return;

    const items = track.querySelectorAll('.carousel-item');
    const dots = dotsContainer.querySelectorAll('.carousel-dot');

    const scrollLeft = track.scrollLeft;
    const itemWidth = items[0]?.offsetWidth || 320;
    const gap = 16;

    const activeIndex = Math.round(scrollLeft / (itemWidth + gap));

    dots.forEach((dot, index) => {
        if (index === activeIndex) {
            dot.classList.add('active');
        } else {
            dot.classList.remove('active');
        }
    });
}

window.scrollCarousel = scrollCarousel;
window.initCarouselDots = initCarouselDots;
