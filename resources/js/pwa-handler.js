let deferredPrompt;
window.addEventListener('beforeinstallprompt', (e) => {
    e.preventDefault();
    deferredPrompt = e;
    const installBtn = document.getElementById('pwa-install-btn');
    if (installBtn) installBtn.style.display = 'block';
});

window.addEventListener('online', () => {
    console.log('আপনি অনলাইনে আছেন');
});

window.addEventListener('offline', () => {
    console.log('আপনি অফলাইনে আছেন। ক্যাশ ডাটা লোড হচ্ছে...');
});
