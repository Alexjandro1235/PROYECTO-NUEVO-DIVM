const slides = document.querySelectorAll('.slide');
const prev = document.querySelector('.prev');
const next = document.querySelector('.next');
let current = 0;

function showSlide(index) {
    slides.forEach((slide, i) => {
        slide.classList.remove('active');
        if(i === index) slide.classList.add('active');
    });
}

prev.addEventListener('click', () => {
    current = (current - 1 + slides.length) % slides.length;
    showSlide(current);
});

next.addEventListener('click', () => {
    current = (current + 1) % slides.length;
    showSlide(current);
});

// Opcional: auto slide cada 3 segundos
setInterval(() => {
    current = (current + 1) % slides.length;
    showSlide(current);
}, 3000);
