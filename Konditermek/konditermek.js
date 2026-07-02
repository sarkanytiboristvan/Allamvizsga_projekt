// Konditerem filtering and search functionality

document.addEventListener('DOMContentLoaded', function() {
    const searchInput = document.getElementById('searchInput');
    const locationFilter = document.getElementById('locationFilter');
    const priceFilter = document.getElementById('priceFilter');
    const openFilter = document.getElementById('openFilter');
    const gymCards = document.querySelectorAll('.gym-card');

    // Function to filter gyms
    function filterGyms() {
        const searchTerm = searchInput.value.toLowerCase();
        const locationValue = locationFilter.value;
        const priceValue = priceFilter.value;
        const openValue = openFilter.value;

        gymCards.forEach(card => {
            const gymName = card.querySelector('h3').textContent.toLowerCase();
            const gymLocation = card.getAttribute('data-location');
            const gymPrice = card.getAttribute('data-price');
            const gymOpen = card.getAttribute('data-open');

            let showCard = true;

            // Keresés filter
            if (searchTerm && !gymName.includes(searchTerm)) {
                showCard = false;
            }

            // Location filter
            if (locationValue !== 'all' && gymLocation !== locationValue) {
                showCard = false;
            }

            // Price filter
            if (priceValue !== 'all' && gymPrice !== priceValue) {
                showCard = false;
            }

            // Nyitott szűrő
            if (openValue !== 'all') {
                if (openValue === 'open' && gymOpen === 'closed') {
                    showCard = false;
                } else if (openValue === '24h' && gymOpen !== '24h') {
                    showCard = false;
                }
            }

            // Kártya megjelenítése vagy elrejtése
            if (showCard) {
                card.classList.remove('hidden');
                setTimeout(() => {
                    card.style.opacity = '1';
                    card.style.transform = 'translateY(0)';
                }, 10);
            } else {
                card.style.opacity = '0';
                card.style.transform = 'translateY(20px)';
                setTimeout(() => {
                    card.classList.add('hidden');
                }, 300);
            }
        });

        // Ellenőrzi, hogy látható-e kártya
        const visibleCards = document.querySelectorAll('.gym-card:not(.hidden)');
        if (visibleCards.length === 0) {
            showNoResultsMessage();
        } else {
            hideNoResultsMessage();
        }
    }

    // Function to show no results message
    function showNoResultsMessage() {
        let noResultsDiv = document.getElementById('noResults');
        if (!noResultsDiv) {
            noResultsDiv = document.createElement('div');
            noResultsDiv.id = 'noResults';
            noResultsDiv.style.cssText = `
                text-align: center;
                padding: 3rem;
                grid-column: 1 / -1;
            `;
            noResultsDiv.innerHTML = `
                <i class="fas fa-search" style="font-size: 4rem; color: #ccc; margin-bottom: 1rem;"></i>
                <h3 style="color: #666; margin-bottom: 0.5rem;">Nincs találat</h3>
                <p style="color: #999;">Próbálj meg más szűrési feltételeket!</p>
            `;
            document.getElementById('gymsGrid').appendChild(noResultsDiv);
        }
        noResultsDiv.style.display = 'block';
    }

    // Function to hide no results message
    function hideNoResultsMessage() {
        const noResultsDiv = document.getElementById('noResults');
        if (noResultsDiv) {
            noResultsDiv.style.display = 'none';
        }
    }

    // Eseményfigyelők
    searchInput.addEventListener('input', filterGyms);
    locationFilter.addEventListener('change', filterGyms);
    priceFilter.addEventListener('change', filterGyms);
    openFilter.addEventListener('change', filterGyms);

    // Smooth scroll for anchor links
    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
        anchor.addEventListener('click', function (e) {
            e.preventDefault();
            const target = document.querySelector(this.getAttribute('href'));
            if (target) {
                target.scrollIntoView({
                    behavior: 'smooth',
                    block: 'start'
                });
            }
        });
    });

    // Add animation on scroll
    const observerOptions = {
        threshold: 0.1,
        rootMargin: '0px 0px -50px 0px'
    };

    const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.style.opacity = '1';
                entry.target.style.transform = 'translateY(0)';
            }
        });
    }, observerOptions);

    // Initially set opacity for animation
    gymCards.forEach(card => {
        card.style.opacity = '0';
        card.style.transform = 'translateY(20px)';
        card.style.transition = 'opacity 0.5s ease, transform 0.5s ease';
        observer.observe(card);
    });
});