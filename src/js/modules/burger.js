export function initBurger() {
  const burger = document.querySelector("[data-burger]");
  const nav = document.querySelector("[data-nav]");

  if (!burger || !nav) return;

  const openMenu = () => {
    burger.classList.add("is-active");
    nav.classList.add("is-active");
    burger.setAttribute("aria-expanded", "true");
    document.body.style.overflow = "hidden";
  };

  const closeMenu = () => {
    if (!burger.classList.contains("is-active")) return;
    burger.classList.remove("is-active");
    nav.classList.remove("is-active");
    burger.setAttribute("aria-expanded", "false");
    document.body.style.overflow = "";
  };

  const toggleMenu = () => {
    if (burger.classList.contains("is-active")) {
      closeMenu();
    } else {
      openMenu();
    }
  };

  burger.addEventListener("click", toggleMenu);

  nav.addEventListener("click", (event) => {
    const isInteractiveClick = event.target.closest("a, button");
    if (isInteractiveClick || event.target === nav || event.target.closest(".header__menu") === event.target) {
      closeMenu();
    }
  });

  document.addEventListener("keydown", (event) => {
    if (event.key === "Escape") {
      closeMenu();
    }
  });
}
