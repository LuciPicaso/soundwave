'use strict';

const favoriteButtons = document.querySelectorAll('.favorite-btn');
const searchInput = document.getElementById('searchInput');

favoriteButtons.forEach((button) => {
    button.addEventListener('click', (event) => {
        event.preventDefault();
        event.stopPropagation();

        button.classList.toggle('is-active');
        button.textContent = button.classList.contains('is-active') ? '♥' : '♡';
    });
});

if (searchInput) {
    searchInput.form?.addEventListener('submit', event => {
        event.preventDefault();
        document.getElementById('catalog')?.scrollIntoView();
    });
    searchInput.addEventListener('input', () => {
        const value = searchInput.value.trim().toLowerCase();
        const cards = document.querySelectorAll('.product-card, .category-card');

        cards.forEach((card) => {
            const title = card.textContent.toLowerCase();
            const isVisible = title.includes(value);

            card.style.display = isVisible ? '' : 'none';
        });
    });
}