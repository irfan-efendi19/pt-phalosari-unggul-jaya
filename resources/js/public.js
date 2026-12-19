import '@fortawesome/fontawesome-free/css/all.min.css';
import 'aos/dist/aos.css';
import Alpine from 'alpinejs';
import AOS from 'aos';

window.Alpine = Alpine;
window.AOS = AOS;

Alpine.start();

AOS.init({
    duration: 600,
    easing: 'ease-out-cubic',
    once: true,
    offset: 48,
    disable: () => window.matchMedia('(prefers-reduced-motion: reduce)').matches,
});

window.addEventListener('load', () => {
    AOS.refresh();
});
