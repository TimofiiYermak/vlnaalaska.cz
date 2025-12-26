"use strict";

(() => {
  const COMPACT_SELECTOR = ".vlna-compact-header";
  const MAIN_SELECTOR = ".vlna-main-header";
  const SHOW_OFFSET = 100;

  const compact = document.querySelector(COMPACT_SELECTOR);
  const main = document.querySelector(MAIN_SELECTOR);
  if (!compact || !main) return;

  let lastY = window.scrollY;
  let pending = false;

  const shouldShow = (y, scrollingDown) => y > SHOW_OFFSET && scrollingDown;
  const shouldHide = (y, scrollingDown, mainTop) =>
    !scrollingDown && (y <= SHOW_OFFSET || mainTop >= 0);

  const onUpdate = () => {
    const y = window.scrollY;
    const scrollingDown = y > lastY;
    const mainTop = main.getBoundingClientRect().top;

    if (shouldShow(y, scrollingDown)) compact.classList.add("is-visible");
    else if (shouldHide(y, scrollingDown, mainTop))
      compact.classList.remove("is-visible");

    lastY = y;
    pending = false;
  };

  const onScroll = () => {
    if (!pending) {
      pending = true;
      requestAnimationFrame(onUpdate);
    }
  };

  window.addEventListener("scroll", onScroll, { passive: true });

  // initial state on load
  const init = () => {
    const y = window.scrollY;
    if (y > SHOW_OFFSET && y > lastY) compact.classList.add("is-visible");
    else compact.classList.remove("is-visible");
    lastY = y;
  };

  if (document.readyState === "loading") {
    document.addEventListener("DOMContentLoaded", init);
  } else {
    init();
  }
})();
