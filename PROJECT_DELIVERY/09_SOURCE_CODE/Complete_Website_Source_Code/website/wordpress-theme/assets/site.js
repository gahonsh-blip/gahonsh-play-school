(() => {
  'use strict';

  const navToggle = document.querySelector('.nav-toggle');
  const navigation = document.querySelector('#primary-navigation');

  if (navToggle && navigation) {
    navToggle.addEventListener('click', () => {
      const isOpen = navToggle.getAttribute('aria-expanded') === 'true';
      navToggle.setAttribute('aria-expanded', String(!isOpen));
      navigation.classList.toggle('is-open', !isOpen);
    });

    navigation.addEventListener('click', (event) => {
      if (event.target instanceof HTMLAnchorElement) {
        navToggle.setAttribute('aria-expanded', 'false');
        navigation.classList.remove('is-open');
      }
    });
  }

  const htmlLanguage = document.documentElement.lang.startsWith('hi') ? 'hi' : 'en';
  document.cookie = `gahonsh_lang=${htmlLanguage}; path=/; max-age=31536000; samesite=lax${location.protocol === 'https:' ? '; secure' : ''}`;

  document.querySelectorAll('[data-carousel]').forEach((carousel) => {
    const slides = Array.from(carousel.querySelectorAll('[data-slide]'));
    const status = carousel.querySelector('[data-carousel-status]');
    const toggleButton = carousel.querySelector('[data-carousel-toggle]');
    const isPhotoCarousel = carousel.dataset.carouselKind === 'photos';
    const slideType = isPhotoCarousel
      ? (htmlLanguage === 'hi' ? 'फोटो स्लाइडशो' : 'photo slideshow')
      : (htmlLanguage === 'hi' ? 'चित्र स्लाइडशो' : 'illustration slideshow');
    if (slides.length < 2 || !status) return;

    let activeIndex = 0;
    let isPaused = false;
    let timerId;

    const showSlide = (nextIndex) => {
      activeIndex = (nextIndex + slides.length) % slides.length;
      slides.forEach((slide, index) => {
        const active = index === activeIndex;
        slide.hidden = !active;
        slide.classList.toggle('is-active', active);
        slide.setAttribute('aria-hidden', String(!active));
      });
      status.textContent = `${activeIndex + 1} / ${slides.length}`;
    };

    const stop = () => {
      if (timerId) window.clearInterval(timerId);
      timerId = undefined;
    };
    const start = () => {
      stop();
      if (!isPaused && !window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
        timerId = window.setInterval(() => showSlide(activeIndex + 1), 6000);
      }
    };

    if (window.matchMedia('(prefers-reduced-motion: reduce)').matches && toggleButton) {
      toggleButton.hidden = true;
    }

    toggleButton?.addEventListener('click', () => {
      isPaused = !isPaused;
      toggleButton.setAttribute('aria-pressed', String(isPaused));
      toggleButton.textContent = isPaused ? (htmlLanguage === 'hi' ? 'चलाएँ' : 'Play') : (htmlLanguage === 'hi' ? 'रोकें' : 'Pause');
      toggleButton.setAttribute('aria-label', isPaused
        ? (htmlLanguage === 'hi' ? `${slideType} चलाएँ` : `Play ${slideType}`)
        : (htmlLanguage === 'hi' ? `${slideType} रोकें` : `Pause ${slideType}`));
      start();
    });

    carousel.querySelector('[data-carousel-prev]')?.addEventListener('click', () => {
      showSlide(activeIndex - 1);
      start();
    });
    carousel.querySelector('[data-carousel-next]')?.addEventListener('click', () => {
      showSlide(activeIndex + 1);
      start();
    });
    carousel.addEventListener('mouseenter', stop);
    carousel.addEventListener('mouseleave', start);
    carousel.addEventListener('focusin', stop);
    carousel.addEventListener('focusout', start);
    showSlide(0);
    start();
  });

  document.querySelector('[data-print-form]')?.addEventListener('click', () => window.print());

  const schedulePrintButton = document.querySelector('[data-print-schedule]');
  if (schedulePrintButton) {
    schedulePrintButton.addEventListener('click', () => {
      document.body.classList.add('printing-schedule');
      window.print();
    });
    window.addEventListener('afterprint', () => document.body.classList.remove('printing-schedule'));
  }
})();
