export function initTestimonialsSlider() {
  const slider = document.querySelector("[data-testimonials-slider]");
  if (!slider) return;

  const viewport = slider.querySelector(".testimonials__viewport");
  const track = slider.querySelector("[data-testimonials-track]");
  const slides = Array.from(slider.querySelectorAll("[data-testimonials-slide]"));
  const prevBtn = slider.querySelector("[data-testimonials-prev]");
  const nextBtn = slider.querySelector("[data-testimonials-next]");
  const counterEl = slider.querySelector("[data-testimonials-counter]");

  if (!track || !slides.length) return;

  if (slides.length <= 1) {
    if (prevBtn) prevBtn.hidden = true;
    if (nextBtn) nextBtn.hidden = true;
    if (counterEl) counterEl.hidden = true;
    return;
  }

  let currentIndex = 0;

  const updateSlider = () => {
    track.style.transform = `translateX(-${currentIndex * 100}%)`;
    if (prevBtn) prevBtn.disabled = currentIndex === 0;
    if (nextBtn) nextBtn.disabled = currentIndex === slides.length - 1;
    if (counterEl) {
      counterEl.textContent = `${currentIndex + 1} / ${slides.length}`;
    }
  };

  const goToPrev = () => {
    if (currentIndex > 0) {
      currentIndex -= 1;
      updateSlider();
    }
  };

  const goToNext = () => {
    if (currentIndex < slides.length - 1) {
      currentIndex += 1;
      updateSlider();
    }
  };

  prevBtn?.addEventListener("click", goToPrev);
  nextBtn?.addEventListener("click", goToNext);

  // Поддержка свайпа пальцем на сенсорных экранах
  if (viewport) {
    let touchStartX = 0;
    let touchStartY = 0;
    let touchEndX = 0;
    let touchEndY = 0;
    const swipeThreshold = 40;

    viewport.addEventListener(
      "touchstart",
      (event) => {
        const touch = event.changedTouches[0];
        touchStartX = touch.clientX;
        touchStartY = touch.clientY;
      },
      { passive: true },
    );

    viewport.addEventListener(
      "touchend",
      (event) => {
        const touch = event.changedTouches[0];
        touchEndX = touch.clientX;
        touchEndY = touch.clientY;

        const deltaX = touchEndX - touchStartX;
        const deltaY = touchEndY - touchStartY;

        // Срабатывает только если жест преимущественно горизонтальный и превышает порог
        if (Math.abs(deltaX) > Math.abs(deltaY) && Math.abs(deltaX) > swipeThreshold) {
          if (deltaX < 0) {
            goToNext();
          } else {
            goToPrev();
          }
        }
      },
      { passive: true },
    );
  }

  updateSlider();
}
