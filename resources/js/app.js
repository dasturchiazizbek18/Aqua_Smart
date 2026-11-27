import './bootstrap';
import '../css/aqua-smart.css';

import Alpine from 'alpinejs';
import { initAquaSmart } from './aqua-smart';

window.Alpine = Alpine;

Alpine.start();

if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', initAquaSmart);
} else {
    initAquaSmart();
}
