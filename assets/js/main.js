
import 'bootstrap/dist/css/bootstrap.min.css';
import 'bootstrap-icons/font/bootstrap-icons.css';
import 'bootstrap';
import '../scss/main.scss';
import './product-gallery.js';
import './single-product-gallery.js';

document.addEventListener('DOMContentLoaded', () => {

    const menuToggle = document.querySelector('.menu-toggle');
    const navigation = document.querySelector('.primary-navigation');

    if (!menuToggle || !navigation) {
        return;
    }

    // Open and close mobile navigation
    const closeMenu = () => {
        menuToggle.setAttribute('aria-expanded', 'false');
        menuToggle.setAttribute('aria-label', 'Open navigation menu');

        navigation.classList.remove('is-open');
        menuToggle.classList.remove('is-active');
    };

    const openMenu = () => {
        menuToggle.setAttribute('aria-expanded', 'true');
        menuToggle.setAttribute('aria-label', 'Close navigation menu');

        navigation.classList.add('is-open');
        menuToggle.classList.add('is-active');
    };

    menuToggle.addEventListener('click', () => {
        const isExpanded =
            menuToggle.getAttribute('aria-expanded') === 'true';

        if (isExpanded) {
            closeMenu();
        } else {
            openMenu();
        }
    });

    // Close menu after selecting a navigation link
    navigation.querySelectorAll('a').forEach((link) => {
        link.addEventListener('click', closeMenu);
    });

    // Close menu with Escape key
    document.addEventListener('keydown', (event) => {
        if (event.key === 'Escape') {
            closeMenu();
        }
    });

    // Close menu when clicking outside
    document.addEventListener('click', (event) => {
        if (
            !navigation.contains(event.target) &&
            !menuToggle.contains(event.target)
        ) {
            closeMenu();
        }
    });

    // Reset navigation when returning to desktop
    window.matchMedia('(min-width: 992px)').addEventListener(
        'change',
        (event) => {
            if (event.matches) {
                closeMenu();
            }
        }
    );

});
