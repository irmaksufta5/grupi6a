const slides = [...document.querySelectorAll(".event-slide")];
const dots = [...document.querySelectorAll(".carousel-dot")];
const arrowButtons = document.querySelectorAll(".carousel-arrow");
let activeSlide = 0;

function showSlide(index) {
  activeSlide = (index + slides.length) % slides.length;

  slides.forEach((slide, slideIndex) => {
    slide.hidden = slideIndex !== activeSlide;
  });

  dots.forEach((dot, dotIndex) => {
    const isActive = dotIndex === activeSlide;
    dot.classList.toggle("is-active", isActive);
    dot.setAttribute("aria-pressed", String(isActive));
  });
}

arrowButtons.forEach((button) => {
  button.addEventListener("click", () => {
    showSlide(activeSlide + Number(button.dataset.step));
  });
});

dots.forEach((button) => {
  button.addEventListener("click", () => showSlide(Number(button.dataset.slide)));
});

showSlide(0);
