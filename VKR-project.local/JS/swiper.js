const swiper = new Swiper('.swiper', {
  speed: 1200,
  spaceBetween: 100,
  loop: true,
  centeredSlidesBounds: true,
  pagination: {
    el: '.swiper-pagination',
  },
  mousewheel: {
    invert: true,},
  autoplay: {
   delay: 5000,},
});