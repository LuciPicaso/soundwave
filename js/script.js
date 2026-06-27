'use strict';

const favoriteButtons = document.querySelectorAll('.favorite-btn');
const cartButton = document.getElementById('cartButton');
const searchInput = document.getElementById('searchInput');

let cartCounter = 0;

favoriteButtons.forEach((button) => {
    button.addEventListener('click', (event) => {
        event.preventDefault();
        event.stopPropagation();

        button.classList.toggle('is-active');
        button.textContent = button.classList.contains('is-active') ? '♥' : '♡';
    });
});

document.querySelectorAll('.product-card, .category-card').forEach((card) => {
    card.addEventListener('click', () => {
        cartCounter += 1;

        if (cartButton) {
            cartButton.textContent = `🛒 ${cartCounter}`;
        }
    });
});

if (searchInput) {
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