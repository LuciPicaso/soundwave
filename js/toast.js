const message = document.querySelector('.shop-message');
if (message) {
    message.classList.add('toast');
    const close = document.createElement('button');
    close.textContent = '×';
    close.setAttribute('aria-label', 'Закрыть уведомление');
    close.onclick = () => message.remove();
    message.append(close);
    const timer = setTimeout(() => message.remove(), 6000);
    message.addEventListener('focusin', () => clearTimeout(timer));
    message.addEventListener('mouseenter', () => clearTimeout(timer));
}
