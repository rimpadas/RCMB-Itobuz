jQuery(document).ready(function ($) {

  $('.rcmb-life-swiper-slider').each(function () {

    const $slider = $(this);
    const slidesDesktop = parseFloat($slider.data('slides')) || 1;
    const slidesTablet  = parseFloat($slider.data('slides-tablet')) || 2;
    const slidesMobile  = parseFloat($slider.data('slides-mobile')) || 1;
    const isRTL = $slider.attr('dir') === 'rtl';

    new Swiper(this, {
      loop: true,
      direction: 'horizontal',
      slidesPerGroup: 1,
      speed: 1000, 

      autoplay: {
        delay: 300,
        disableOnInteraction: false,
        reverseDirection: true,
        pauseOnMouseEnter: true
      },

      rtl: isRTL,
      watchOverflow: true,

      /* 🔥 Default (desktop fallback) */
      slidesPerView: slidesDesktop,
      spaceBetween: 20,

      /* 🔥 Responsive control */
      breakpoints: {
        0: {
          slidesPerView: slidesMobile,
          spaceBetween: 10
        },
        768: {
          slidesPerView: slidesTablet,
          spaceBetween: 15
        },
        1024: {
          slidesPerView: slidesDesktop,
          spaceBetween: 18
        }
      }
    });

  });

});
