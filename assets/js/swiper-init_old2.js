document.addEventListener('DOMContentLoaded', function () {
  console.log('[Swiper] DOMContentLoaded déclenché.');

  const initSwiper = () => {
    const slider = document.querySelector('.custom-slider');

    if (!slider) {
      console.error('[Swiper] .custom-slider non trouvé dans le DOM.');
      return;
    }

    console.log('[Swiper] .custom-slider trouvé.');

    const prevBtn = document.querySelector('.swiper-button-prev');
    const nextBtn = document.querySelector('.swiper-button-next');

    if (!prevBtn || !nextBtn) {
      console.warn('[Swiper] Flèches de navigation non trouvées.');
    } else {
      console.log('[Swiper] Flèches de navigation détectées.');
    }

    if (typeof Swiper !== 'function') {
      console.error('[Swiper] Swiper n’est pas chargé !');
      return;
    } else {
      console.log('[Swiper] Swiper est bien chargé.');
    }

    const swiper = new Swiper(slider, {
      slidesPerView: 1,
      loop: true,
      autoplay: {
        delay: 4000,
        disableOnInteraction: false,
      },
      navigation: {
        nextEl: '.swiper-button-next',
        prevEl: '.swiper-button-prev',
      },
      pagination: {
        el: '.swiper-pagination',
        clickable: true,
      },
      on: {
        init: () => {
          console.log('[Swiper] Instance initialisée avec succès.');
        },
      }
    });

    // Test manuel des flèches
    if (nextBtn) {
      nextBtn.addEventListener('click', () => {
        console.log('[Swiper] Clic flèche suivante détecté.');
      });
    }
    if (prevBtn) {
      prevBtn.addEventListener('click', () => {
        console.log('[Swiper] Clic flèche précédente détecté.');
      });
    }
  };

  // Exécution légèrement différée pour laisser le DOM se charger complètement
  setTimeout(initSwiper, 100);
});