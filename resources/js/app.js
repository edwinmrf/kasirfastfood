import { CraveStore, initGlobalShell } from './crave-store';

window.CraveStore = CraveStore;

document.addEventListener('DOMContentLoaded', () => {
    initGlobalShell();
});
