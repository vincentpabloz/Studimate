(() => {
  const carousel = document.querySelector('[data-auth-slideshow]');
  if (!carousel) return;

  const slides = Array.from(carousel.querySelectorAll('[data-auth-slide]'));
  const dots = Array.from(document.querySelectorAll('[data-auth-slide-to]'));

  if (slides.length < 2) return;

  let activeIndex = 0;
  let pointerStart = null;

  function loadSlide(index) {
    const image = slides[index].querySelector('img[data-auth-slide-src]');
    if (image && !image.hasAttribute('src')) {
      image.src = image.dataset.authSlideSrc;
    }
  }

  function showSlide(index) {
    activeIndex = (index + slides.length) % slides.length;
    slides.forEach((slide, slideIndex) => {
      const active = slideIndex === activeIndex;
      slide.classList.toggle('is-active', active);
      slide.setAttribute('aria-hidden', active ? 'false' : 'true');
      dots[slideIndex].classList.toggle('is-active', active);
      dots[slideIndex].setAttribute('aria-pressed', active ? 'true' : 'false');
    });
    loadSlide(activeIndex);
    loadSlide((activeIndex + 1) % slides.length);
  }

  dots.forEach((dot, index) => {
    dot.addEventListener('click', () => showSlide(index));
  });

  carousel.addEventListener('pointerdown', event => {
    if (event.pointerType === 'mouse' && event.button !== 0) return;
    pointerStart = {x: event.clientX, y: event.clientY, id: event.pointerId};
    carousel.setPointerCapture(event.pointerId);
  });
  carousel.addEventListener('pointerup', event => {
    if (!pointerStart || pointerStart.id !== event.pointerId) return;
    const deltaX = event.clientX - pointerStart.x;
    const deltaY = event.clientY - pointerStart.y;
    pointerStart = null;
    if (Math.abs(deltaX) < 40 || Math.abs(deltaX) < Math.abs(deltaY) * 1.2) return;
    showSlide(activeIndex + (deltaX < 0 ? 1 : -1));
  });
  carousel.addEventListener('pointercancel', () => {
    pointerStart = null;
  });
  carousel.addEventListener('keydown', event => {
    if (event.key === 'ArrowRight') showSlide(activeIndex + 1);
    if (event.key === 'ArrowLeft') showSlide(activeIndex - 1);
  });
})();
