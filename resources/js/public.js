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
    disable: () =>
        window.matchMedia('(prefers-reduced-motion: reduce)').matches,
});

window.addEventListener('load', () => {
    AOS.refresh();
});

// Hide the floating chat widget while the footer is in view so it doesn't
// cover footer links on small screens.
const chatWidget = document.getElementById('puj-chat-widget');
const siteFooter = document.getElementById('site-footer');

if (chatWidget && siteFooter && 'IntersectionObserver' in window) {
    const footerObserver = new IntersectionObserver((entries) => {
        entries.forEach((entry) => {
            chatWidget.classList.toggle('is-hidden', entry.isIntersecting);
        });
    });

    footerObserver.observe(siteFooter);
}
