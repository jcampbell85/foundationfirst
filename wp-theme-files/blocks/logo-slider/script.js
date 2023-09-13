const swiperTop = new Swiper('.logos-slider .swiper__top', {
  autoplay: {
    delay: 1,
    disableOnInteraction: false,
  },
  speed: 6000,
  spaceBetween: 0,
  centeredSlides: true,
  loop: true,
  slidesPerView: 'auto',
  allowTouchMove: false
});

const swiperBottom = new Swiper('.logos-slider .swiper__bottom', {
  autoplay: {
    delay: 1,
    disableOnInteraction: false,
    reverseDirection: true
  },
  speed: 6000,
  spaceBetween: 0,
  centeredSlides: true,
  loop: true,
  slidesPerView: 'auto',
  allowTouchMove: false
});