// Light/Dark theme toggle (Optional feature from ticket)
const ThemeManager = {
    init() {
        const savedTheme = localStorage.getItem('theme') || 'dark';
        document.body.classList.toggle('light-theme', savedTheme === 'light');
    },
    toggle() {
        const isLight = document.body.classList.toggle('light-theme');
        localStorage.setItem('theme', isLight ? 'light' : 'dark');
    }
};

document.addEventListener('DOMContentLoaded', () => ThemeManager.init());
