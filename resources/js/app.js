import { initSonicZkSimulator } from './soniczk/simulator';
import { initSonicZkInteractions } from './soniczk/interactions';

document.addEventListener('DOMContentLoaded', () => {
    const menuToggle = document.getElementById('mobile-menu-toggle');
    const mobileDrawer = document.getElementById('mobile-nav-drawer');

    if (menuToggle && mobileDrawer) {
        menuToggle.addEventListener('click', () => {
            const isExpanded = menuToggle.getAttribute('aria-expanded') === 'true';
            menuToggle.setAttribute('aria-expanded', isExpanded ? 'false' : 'true');
            mobileDrawer.classList.toggle('hidden', isExpanded);
        });

        mobileDrawer.querySelectorAll('a').forEach((link) => {
            link.addEventListener('click', () => {
                menuToggle.setAttribute('aria-expanded', 'false');
                mobileDrawer.classList.add('hidden');
            });
        });
    }

    initSonicZkSimulator();
    initSonicZkInteractions();
});
