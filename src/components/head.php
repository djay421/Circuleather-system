<?php
// Gedeelde <head>-inhoud voor alle pagina's (meta, PWA, stijl).
$titel = $titel ?? 'Circuleather — Leeropslag';
?>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
<meta name="theme-color" content="#d8563f">
<meta name="mobile-web-app-capable" content="yes">
<meta name="apple-mobile-web-app-capable" content="yes">
<meta name="apple-mobile-web-app-status-bar-style" content="black-translucent">
<meta name="apple-mobile-web-app-title" content="Leeropslag">
<link rel="manifest" href="manifest.webmanifest">
<link rel="icon" href="assets/icons/icon-192.png" type="image/png">
<link rel="apple-touch-icon" href="assets/icons/apple-touch-icon.png">
<title><?= htmlspecialchars($titel) ?></title>
<link rel="stylesheet" href="assets/css/style.css?v=13">
<script src="assets/js/live.js?v=9"></script>
<script>
/* PWA: service worker registreren — maakt de app installeerbaar en toont
   bij verbindingsverlies een offline-pagina. Registratie is eenmalig en
   werkt op elke https-omgeving (localhost, InfinityFree, tunnel). */
if ('serviceWorker' in navigator) {
    window.addEventListener('load', function () {
        navigator.serviceWorker.register('sw.js').catch(function () {});
    });
}

// PWA install prompt
let deferredPrompt;
window.addEventListener('beforeinstallprompt', (e) => {
    // Prevent Chrome 67 and earlier from automatically showing the prompt
    e.preventDefault();
    // Stash the event so it can be triggered later
    deferredPrompt = e;
    // Show your custom install button/banner
    showInstallPromotion();
});

function showInstallPromotion() {
    // Check if already installed
    if (window.matchMedia('(display-mode: standalone)').matches) {
        return; // Already installed
    }

    // Check if we've already shown the banner this session
    if (sessionStorage.getItem('pwaBannerShown') === 'true') {
        return; // Already shown this session
    }

    // Check if we're on a main page (after login)
    const path = window.location.pathname;
    const isMainPage = path.endsWith('/index.php') || path.endsWith('/index.php/') ||
                      path.includes('/index.php?') || path === '/' ||
                      path.endsWith('/galerij.php') || path.endsWith('/scan.php');

    if (!isMainPage) {
        return; // Only show on main pages
    }

    // Create and show install banner
    const banner = document.createElement('div');
    banner.id = 'pwa-install-banner';
    banner.className = 'pwa-install-banner';
    banner.innerHTML = `
        <div class="pwa-banner-content">
            <div class="pwa-banner-info">
                <h3>Installeer Circuleather als app</h3>
                <p>Voor een snellere, app-achtige ervaring</p>
            </div>
            <div class="pwa-banner-actions">
                <button id="pwa-install-btn" class="pwa-install-button">Installeren</button>
                <button id="pwa-close-btn" class="pwa-close-button">Sluiten</button>
            </div>
        </div>
    `;

    // Add to document
    document.body.appendChild(banner);

    // Mark as shown for this session
    sessionStorage.setItem('pwaBannerShown', 'true');

    // Get elements for event listeners
    const installBtn = banner.querySelector('#pwa-install-btn');
    const closeBtn = banner.querySelector('#pwa-close-btn');

    installBtn.addEventListener('click', async () => {
        banner.style.display = 'none';
        if (deferredPrompt) {
            deferredPrompt.prompt();
            const { outcome } = await deferredPrompt.userChoice;
            if (outcome === 'accepted') {
                console.log('User accepted the install prompt');
            }
            deferredPrompt = null;
        }
    });

    closeBtn.addEventListener('click', () => {
        banner.style.display = 'none';
    });
}

// Hide banner when app is installed
window.addEventListener('appinstalled', () => {
    const banner = document.getElementById('pwa-install-banner');
    if (banner) {
        banner.style.display = 'none';
    }
});
</script>