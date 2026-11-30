import './bootstrap';

import Alpine from 'alpinejs';

window.Alpine = Alpine;

Alpine.start();
document.addEventListener('DOMContentLoaded', () => {
    const btn = document.getElementById('darkToggle');
    const apply = (dark) => document.documentElement.classList.toggle('dark', dark);
    apply(localStorage.theme === 'dark');
    btn?.addEventListener('click', () => {
        localStorage.theme = document.documentElement.classList.contains('dark') ? 'light' : 'dark';
        apply(localStorage.theme === 'dark');
    });
});