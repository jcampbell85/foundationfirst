const heroSlider = new Swiper('#hero-slider .swiper', {
  autoplay: false,
  //  autoplay: {
  //    disableOnInteraction: false,
  //    pauseOnMouseEnter: true
  //  },
  loop: jQuery('#hero-slider .swiper-slide').length > 1,
  watchOverflow: true,
  slidesPerView: 1,
  pagination: {
    el: '.hero-slider-pager.swiper-pagination',
    clickable: true
  }
});