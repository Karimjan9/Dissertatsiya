import './bootstrap';

import Alpine from 'alpinejs';

window.Alpine = Alpine;

if (document.querySelector('[data-codelab-editor]')) {
    import('./codelab/editor')
        .then(() => Alpine.start())
        .catch(() => Alpine.start());
} else {
    Alpine.start();
}
