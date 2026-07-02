// Nyelv dropdown
const langBtn = document.getElementById('langBtn');
const langDropdown = document.getElementById('langDropdown');

// Megjelenés rámutatásra
langBtn.addEventListener('mouseenter', () => {
    langDropdown.classList.add('active');
});

// Eltűnés elhagyáskor
langBtn.addEventListener('mouseleave', () => {
    langDropdown.classList.remove('active');
});

// Annak biztosítása, hogy a menü akkor is nyitva maradjon, ha a legördülő menüre mutatunk
langDropdown.addEventListener('mouseenter', () => {
    langDropdown.classList.add('active');
});

langDropdown.addEventListener('mouseleave', () => {
    langDropdown.classList.remove('active');
});


// Nyelvváltás
function changeLang(code) {
    document.getElementById('currentLang').textContent = code;
    langDropdown.classList.remove('active');
}

// Smooth scroll anchor linkekhez
document.addEventListener('DOMContentLoaded', function() {
    // Ha van hash az URL-ben, görgetjünk oda
    if (window.location.hash) {
        setTimeout(function() {
            const element = document.querySelector(window.location.hash);
            if (element) {
                element.scrollIntoView({ behavior: 'smooth', block: 'start' });
            }
        }, 100);
    }
});
// HAMBURGER MENÜ
const hamburgerBtn = document.getElementById('hamburgerBtn');
const navMenu = document.getElementById('navMenu');
const navOverlay = document.getElementById('navOverlay');

if (hamburgerBtn) {
    hamburgerBtn.addEventListener('click', function() {
        hamburgerBtn.classList.toggle('active');
        navMenu.classList.toggle('active');
        navOverlay.classList.toggle('active');
    });

    navOverlay.addEventListener('click', function() {
        hamburgerBtn.classList.remove('active');
        navMenu.classList.remove('active');
        navOverlay.classList.remove('active');
    });

    const navLinks = navMenu.querySelectorAll('a');
    navLinks.forEach(link => {
        link.addEventListener('click', function() {
            if (window.innerWidth <= 1024) {
                hamburgerBtn.classList.remove('active');
                navMenu.classList.remove('active');
                navOverlay.classList.remove('active');
            }
        });
    });
}
// DROPDOWN MENÜK
const dropdownToggles = document.querySelectorAll('[data-dropdown]');

dropdownToggles.forEach(toggle => {
    toggle.addEventListener('click', function(e) {
        e.stopPropagation();
        const parentLi = this.closest('li');
        const isOpen = parentLi.classList.contains('open');

        document.querySelectorAll('.nav-menu > li.open').forEach(li => {
            li.classList.remove('open');
        });

        if (!isOpen) {
            parentLi.classList.add('open');
        }
    });
});

document.addEventListener('click', function(e) {
    if (!e.target.closest('.has-dropdown')) {
        document.querySelectorAll('.nav-menu > li.open').forEach(li => {
            li.classList.remove('open');
        });
    }
});