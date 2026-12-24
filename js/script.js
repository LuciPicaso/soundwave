'use strict';

const carousel = document.querySelector('.carousel');
if (carousel) {
    const slides = [...carousel.querySelectorAll('.slide')];
    const pause = carousel.querySelector('.pause');
    const motion = matchMedia('(prefers-reduced-motion: reduce)');
    let stopped = motion.matches;
    let active = 0;
    let timer;

    function schedule() {
        clearInterval(timer);
        if (!stopped && !document.hidden && !carousel.querySelector('.slide:focus')) {
            timer = setInterval(() => move(1), 3000);
        }
        pause.textContent = stopped ? '▶' : 'Ⅱ';
        pause.setAttribute('aria-label', stopped ? 'Продолжить показ' : 'Приостановить показ');
    }

    function move(step) {
        slides[active].hidden = true;
        active = (active + step + slides.length) % slides.length;
        slides[active].hidden = false;
        slides[active].classList.add('enter');
        carousel.querySelector('.counter').textContent = '0' + (active + 1) + ' / 0' + slides.length;
    }

    for (const button of carousel.querySelectorAll('[data-step]')) {
        button.addEventListener('click', () => {
            move(Number(button.dataset.step));
            schedule();
        });
    }
    pause.addEventListener('click', () => {
        stopped = !stopped;
        schedule();
    });
    carousel.addEventListener('focusin', schedule);
    carousel.addEventListener('focusout', () => setTimeout(schedule, 0));
    document.addEventListener('visibilitychange', schedule);
    motion.addEventListener('change', () => {
        stopped = motion.matches;
        schedule();
    });
    schedule();
}

document.querySelectorAll('.favorite-btn').forEach(button => {
    button.setAttribute('aria-pressed', 'false');
    button.addEventListener('click', () => {
        const on = button.classList.toggle('is-active');
        button.textContent = on ? '♥' : '♡';
        button.setAttribute('aria-pressed', String(on));
        button.setAttribute('aria-label', on ? 'Убрать из избранного' : 'В избранное');
    });
});

const search = document.getElementById('searchInput');
if (search) {
    search.form.addEventListener('submit', event => {
        event.preventDefault();
        document.getElementById('catalog').scrollIntoView();
    });
    search.addEventListener('input', () => {
        const query = search.value.trim().toLowerCase();
        let found = false;
        document.querySelectorAll('.product-card').forEach(card => {
            card.hidden = !card.querySelector('h3').textContent.toLowerCase().includes(query);
            if (!card.hidden) found = true;
        });
        document.getElementById('no-results').hidden = found;
    });
}
