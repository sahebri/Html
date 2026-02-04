let index = 0;
const slides = document.querySelector(".slides");
const dots = document.querySelectorAll(".dot");
const totalSlides = dots.length;
let autoSlide;

/* Next / Prev buttons */
function moveSlide(step) {
    index += step;

    if (index < 0) index = totalSlides - 1;
    if (index >= totalSlides) index = 0;

    updateSlide();
    resetAutoSlide();
}

/* Dot navigation */
function goToSlide(n) {
    index = n;
    updateSlide();
    resetAutoSlide();
}

/* Update slide position */
function updateSlide() {
    slides.style.transform = `translateX(-${index * 100}%)`;
    dots.forEach(dot => dot.classList.remove("active"));
    dots[index].classList.add("active");
}

/* Auto slide every 3 seconds */
function startAutoSlide() {
    autoSlide = setInterval(() => {
        index++;
        if (index >= totalSlides) index = 0;
        updateSlide();
    }, 3000);
}

/* Reset auto slide when user clicks */
function resetAutoSlide() {
    clearInterval(autoSlide);
    startAutoSlide();
}

/* Start slider */
updateSlide();
startAutoSlide();
