import './bootstrap';
import 'bootstrap';
import * as bootstrap from 'bootstrap';
window.bootstrap = bootstrap; // Make available globally


import Alpine from 'alpinejs';

document.querySelectorAll('.dropdown-toggle').forEach(dropdown => {
    new bootstrap.Dropdown(dropdown);
});

window.Alpine = Alpine;

Alpine.start();
