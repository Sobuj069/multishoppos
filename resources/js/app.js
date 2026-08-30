import './bootstrap';
import Alpine from 'alpinejs';

// Global High-Speed UI Store
Alpine.store('app', {
    loaded: true,
    sidebarOpen: localStorage.getItem('sidebar_hidden') !== 'true',
    darkMode: localStorage.getItem('theme') === 'dark',
    
    toggleSidebar() {
        this.sidebarOpen = !this.sidebarOpen;
        const container = document.getElementById('containerbar');
        if (container) {
            container.classList.toggle('sidebar-none', !this.sidebarOpen);
        }
        localStorage.setItem('sidebar_hidden', !this.sidebarOpen ? 'true' : 'false');
    },
    
    toggleTheme() {
        this.darkMode = !this.darkMode;
        if (this.darkMode) {
            document.body.classList.add('dark-theme');
            document.documentElement.classList.add('dark-theme');
            localStorage.setItem('theme', 'dark');
        } else {
            document.body.classList.remove('dark-theme');
            document.documentElement.classList.remove('dark-theme');
            localStorage.setItem('theme', 'light');
        }
    }
});

window.Alpine = Alpine;
Alpine.start();
