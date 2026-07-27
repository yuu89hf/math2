import './bootstrap';
import { createIcons, icons } from 'lucide';
import { initMath2App } from './math2/math2App';

document.addEventListener('DOMContentLoaded', () => {
    // Render initial Lucide icons
    createIcons({ icons });

    // Initialize Math2 interactive visual application
    initMath2App();
});
