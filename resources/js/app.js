import './bootstrap';
import './motion';
import Alpine from 'alpinejs';
import { registerMediaLibrary } from './media-library';

registerMediaLibrary(Alpine);

if (! window.Alpine) {
    window.Alpine = Alpine;
    Alpine.start();
} else {
    registerMediaLibrary(window.Alpine);
}
