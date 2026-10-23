<style>
:root {
    --toast-success: #38ef7d;
    --toast-error:   #ff4b2b;
    --toast-warning: #ffb020;
    --toast-info:    #4e73df;
    --toast-bg:      #111827;
    --toast-border:  rgba(255, 255, 255, 0.08);
}

/* KONTEYNER: Ekranning pastki o'ng burchagida Joylashgan */
#toast-container {
    position: fixed;
    bottom: 24px;
    right: 24px;
    display: flex;
    flex-direction: column-reverse; /* Yangi bildirishnomalar eng pastdan chiroyli qalqib chiqishi uchun */
    align-items: flex-end;
    gap: 12px;
    z-index: 99999;
    max-width: calc(100vw - 32px);
    pointer-events: none;
}

/* KARTA STILI (Glassmorphism & Cyber Glow) */
.custom-toast {
    --clr: var(--toast-info);
    position: relative;
    display: flex;
    align-items: center;
    width: 360px;
    max-width: 100%;
    background: rgba(17, 24, 39, 0.92);
    color: #ffffff;
    border: 1px solid var(--toast-border);
    border-left: 4px solid var(--clr);
    border-radius: 12px;
    box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.6), 
                0 0 15px rgba(0, 0, 0, 0.3),
                0 0 20px -5px var(--clr);
    pointer-events: auto;
    opacity: 0;
    overflow: hidden;
    backdrop-filter: blur(12px);
    -webkit-backdrop-filter: blur(12px);
    transition: transform 0.2s ease;
}

.custom-toast:hover {
    transform: translateY(-2px) scale(1.01);
}

.custom-toast.success { --clr: var(--toast-success); }
.custom-toast.error   { --clr: var(--toast-error); }
.custom-toast.warning { --clr: var(--toast-warning); }
.custom-toast.info    { --clr: var(--toast-info); }

/* ANIMATSIYALAR: Pastdan va o'ngdan sakrab chiqish (Spring animation) */
.custom-toast.open { 
    animation: toastBounceIn 0.5s cubic-bezier(0.68, -0.55, 0.265, 1.55) forwards; 
}
.custom-toast.close { 
    animation: toastPopOut 0.35s cubic-bezier(0.7, 0, 0.84, 0) forwards; 
}

@keyframes toastBounceIn {
    0% { 
        opacity: 0; 
        transform: translateY(40px) translateX(60px) scale(0.85); 
    }
    70% {
        transform: translateY(-4px) translateX(0) scale(1.02);
    }
    100% { 
        opacity: 1; 
        transform: translateY(0) translateX(0) scale(1); 
    }
}

@keyframes toastPopOut {
    0% { 
        opacity: 1; 
        transform: translateX(0) scale(1); 
    }
    100% { 
        opacity: 0; 
        transform: translateX(120%) scale(0.9); 
    }
}

/* IKONA TARAFI */
.toast-flag {
    flex-shrink: 0;
    width: 48px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 20px;
    color: var(--clr);
    filter: drop-shadow(0 0 6px var(--clr));
    animation: iconPulse 1.5s ease-in-out infinite alternate;
}

@keyframes iconPulse {
    0% { transform: scale(1); }
    100% { transform: scale(1.1); }
}

/* MATN QTISMI */
.toast-main {
    flex: 1;
    min-width: 0;
    padding: 14px 10px 14px 0;
    display: flex;
    flex-direction: column;
    gap: 3px;
}

.toast-title {
    margin: 0;
    font-size: 13px;
    font-weight: 700;
    letter-spacing: 0.5px;
    color: #ffffff;
}

.toast-message {
    margin: 0;
    font-size: 12.5px;
    line-height: 1.4;
    color: #94a3b8;
    word-break: break-word;
}

/* YOPISH TUGMASI */
.toast-close {
    flex-shrink: 0;
    width: 38px;
    height: 100%;
    background: transparent;
    border: none;
    color: #64748b;
    font-size: 14px;
    cursor: pointer;
    display: flex;
    align-items: center;
    justify-content: center;
    transition: all 0.2s ease;
}

.toast-close:hover { 
    color: #ffffff; 
    transform: rotate(90deg);
}

/* PROGRESS BAR (VAQT CHIZIG'I) */
.toast-progress {
    position: absolute;
    bottom: 0;
    left: 0;
    height: 3px;
    background: var(--clr);
    box-shadow: 0 0 8px var(--clr);
    width: 100%;
    animation: toastProgress linear forwards;
    animation-duration: var(--toast-duration, 3500ms);
}

@keyframes toastProgress {
    0%   { width: 100%; }
    100% { width: 0%; }
}
</style>

<div id="toast-container"></div>

<script>
function showToast(type, title, message, duration = 3500) {
    const container = document.getElementById('toast-container');
    if (!container) return;

    const toast = document.createElement('div');
    toast.className = `custom-toast ${type} open`;
    toast.style.setProperty('--toast-duration', duration + 'ms');

    const icons = {
        success: 'fa-check-circle',
        error:   'fa-times-circle',
        warning: 'fa-exclamation-triangle',
        info:    'fa-info-circle'
    };

    const iconClass = icons[type] || icons.info;

    toast.innerHTML = `
        <div class="toast-flag">
            <i class="fas ${iconClass}"></i>
        </div>
        <div class="toast-main">
            <h6 class="toast-title">${title}</h6>
            <p class="toast-message">${message}</p>
        </div>
        <button class="toast-close" aria-label="Yopish" onclick="closeToast(this.parentElement)">
            <i class="fas fa-times"></i>
        </button>
        <div class="toast-progress"></div>
    `;

    container.appendChild(toast);

    // Belgilangan vaqtdan so'ng avtomatik yopish
    const autoCloseTimeout = setTimeout(() => {
        closeToast(toast);
    }, duration);

    toast.dataset.timeoutId = autoCloseTimeout;
}

function closeToast(toastElement) {
    if (!toastElement || toastElement.classList.contains('close')) return;
    
    if (toastElement.dataset.timeoutId) {
        clearTimeout(toastElement.dataset.timeoutId);
    }

    toastElement.classList.remove('open');
    toastElement.classList.add('close');

    toastElement.addEventListener('animationend', () => {
        toastElement.remove();
    });
}
</script>