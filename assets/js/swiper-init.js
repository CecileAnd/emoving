
window.addEventListener('load', function () {
  new Swiper('.custom-slider', {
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
  });
});

document.addEventListener("DOMContentLoaded", function() {
    const menuToggle = document.querySelector(".menu-toggle");
    const mainNav = document.querySelector(".main-navigation");

    if(menuToggle && mainNav){
        menuToggle.addEventListener("click", function() {
            mainNav.classList.toggle("active");
        });
    }
});

