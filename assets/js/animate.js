"use strict";

document.addEventListener("DOMContentLoaded", () => {
  // Анимация элементов вне слайдера
  const animatedElements = document.querySelectorAll(
    ":not(.swiper-slide) > .animated"
  );

  animatedElements.forEach((animatedElement) => {
    const parentHasClass = animatedElement.closest(".swiper-slide") !== null;
    if (!parentHasClass) {
      const animations = Array.from(animatedElement.classList).filter((cls) =>
        cls.startsWith("animated-")
      );

      const observer = new IntersectionObserver((entries) => {
        entries.forEach((entry) => {
          if (entry.isIntersecting) {
            animations.forEach((anim) => {
              animatedElement.classList.add(anim.replace("animated-", ""));
            });
          }
        });
      });
      observer.observe(animatedElement);
    }
  });

  // Сброс анимаций при смене слайда
  document.addEventListener("blockskitShopSlideChangeTransitionStart", () => {
    document
      .querySelectorAll(".swiper-slide .animated")
      .forEach((animatedElement) => {
        const animations = Array.from(animatedElement.classList).filter((cls) =>
          cls.startsWith("animated-")
        );
        animations.forEach((anim) => {
          animatedElement.classList.remove(anim.replace("animated-", ""));
        });
      });
  });

  // Функция для запуска анимаций внутри слайдера
  function vlna_a_laska_photography_slider_animation(selector) {
    document
      .querySelectorAll(`${selector} .animated`)
      .forEach((animatedElement) => {
        const animations = Array.from(animatedElement.classList).filter((cls) =>
          cls.startsWith("animated-")
        );
        animations.forEach((anim) => {
          animatedElement.classList.add(anim.replace("animated-", ""));
        });
      });
  }

  // Активация анимаций при инициализации слайдера
  document.addEventListener("blockskitShopSlideinit", () => {
    const swiperWrapper = document.querySelector(".swiper-wrapper");
    if (swiperWrapper) {
      const observer = new IntersectionObserver((entries) => {
        entries.forEach((entry) => {
          if (entry.isIntersecting) {
            vlna_a_laska_photography_slider_animation(".swiper-slide-active");
          }
        });
      });
      observer.observe(swiperWrapper);
    }
  });

  // Активация анимаций при окончании смены слайда
  document.addEventListener("blockskitShopSlideChangeTransitionEnd", () => {
    vlna_a_laska_photography_slider_animation(".swiper-slide-active");
  });
});
