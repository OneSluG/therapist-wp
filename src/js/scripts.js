import "@/styles/styles.scss";
import "virtual:svg-icons-register";
import { initBurger } from "./modules/burger.js";
import { initTestimonialsSlider } from "./modules/testimonials.js";
import { initContactForm } from "./modules/contact-form.js";
import { initModals } from "./modules/modal.js";
import { initPhoneMask } from "./modules/phone-mask.js";

document.addEventListener("DOMContentLoaded", () => {
  initBurger();
  initTestimonialsSlider();
  initContactForm();
  initModals();
  initPhoneMask();
});
