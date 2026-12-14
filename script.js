// Ano atual no rodapé (antes era feito pelo PHP)
document.querySelectorAll('.current-year').forEach((el) => {
    el.textContent = new Date().getFullYear();
});

// Alterna entre a foto da banda e as barras SMPTE no monitor CRT
function setupScreenToggle(buttonId, screenId, labels) {
    const button = document.getElementById(buttonId);
    const screen = document.getElementById(screenId);
    if (!button || !screen) return;

    button.addEventListener('click', () => {
        const active = screen.classList.toggle('show-smpte-only');
        button.setAttribute('aria-pressed', String(active));
        if (labels) button.textContent = active ? labels.on : labels.off;
    });
}

// Página inicial
setupScreenToggle('toggleInterferenceBtn', 'homeCrtScreen', {
    on: 'DESLIGAR INTERFERÊNCIA',
    off: 'LIGAR INTERFERÊNCIA'
});

// Página da Diretoria
setupScreenToggle('toggleSignalBtn', 'crtScreen');

// Se uma foto falhar, usa a reserva local ou mostra o quadro vazio
function handleImageError(img) {
    const fallback = img.dataset.fallback;
    if (fallback) {
        delete img.dataset.fallback;
        img.src = fallback;
        return;
    }
    img.style.display = 'none';
    img.parentElement.classList.add('image-error');
}

document.querySelectorAll('img').forEach((img) => {
    img.addEventListener('error', () => handleImageError(img));
    // Cobre imagens que falharam antes de o script carregar
    if (img.complete && img.naturalWidth === 0) handleImageError(img);
});
