import './bootstrap';
import Alpine from 'alpinejs';

// Alpine's core API is sufficient for this application. The collapse plugin
// was imported but never used, so avoid an unnecessary npm dependency.
window.Alpine = Alpine;
Alpine.start();
