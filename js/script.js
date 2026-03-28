/*----------------------------------------
slideshow
----------------------------------------*/
document.addEventListener('DOMContentLoaded', function () {

  const mvSwiper = new Swiper(".mv_swiper", {
    loop: true,
    speed: 2000,
    effect: "fade",

    autoplay: {
      delay: 4000,
      disableOnInteraction: false,
    },

    pagination: {
      el: ".swiper-pagination",
      clickable: true,
    },
  });

  const fairSwiper = new Swiper(".fair_slider", {
    slidesPerView: 1.7,
    spaceBetween: 16,

    navigation: {
      nextEl: ".swiper-button-next",
      prevEl: ".swiper-button-prev",
    },

    breakpoints: {
      768: {
        slidesPerView: 3.6,
        spaceBetween: 24,
      }
    }
  });

  const hamburger = document.querySelector('.hamburger');
  const nav = document.querySelector('.header__nav');
  const logo = document.querySelector('.hamburger_logo');

  if (hamburger && nav && logo) {
    hamburger.addEventListener('click', function () {
      hamburger.classList.toggle('active');
      nav.classList.toggle('active');
      logo.classList.toggle('active');
    });
  }

});


/*----------------------------------------
fadeUp
----------------------------------------*/
window.addEventListener("scroll", function () {
  const elements = document.querySelectorAll(".fadeUp");

  elements.forEach(function (el) {
    const position = el.getBoundingClientRect().top;
    const screenHeight = window.innerHeight;

    if (position < screenHeight - 100) {
      el.classList.add("active");
    }
  });
});