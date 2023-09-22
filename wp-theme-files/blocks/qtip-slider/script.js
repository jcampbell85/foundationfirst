const qtipSlider = new Swiper('#qtip-slider .swiper', {
  autoplay: false,
  // autoplay: {
  //   disableOnInteraction: false,
  //   pauseOnMouseEnter: true
  // },
  loop: jQuery('#qtip-slider .swiper-slide'). length > 1,
  watchOverflow: true,
  slidersPerView: 1,
  pagination: {
    el: '.qtip-slider-pager.swiper-pagination',
    clickable: true
  }
});