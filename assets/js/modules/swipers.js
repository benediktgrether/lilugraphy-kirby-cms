import Swiper from "swiper";
import "swiper/css";

export function initSwipers() {
  document.querySelectorAll(".swiper").forEach((el) => {
    const autoplay = el.dataset.autoplay === "true";

    new Swiper(el, {
      loop: true,
      autoplay: autoplay ? { delay: 3000 } : false,
      pagination: {
        el: el.querySelector(".swiper-pagination"),
        clickable: true,
      },
      navigation: {
        nextEl: el.querySelector(".swiper-button-next"),
        prevEl: el.querySelector(".swiper-button-prev"),
      },
    });
  });
}
