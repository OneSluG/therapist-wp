export function initContactForm() {
  const form = document.querySelector("[data-contact-form]");
  if (!form) return;

  const statusEl = form.querySelector("[data-contact-status]");
  const submitBtn = form.querySelector('button[type="submit"]');

  form.addEventListener("submit", async (event) => {
    event.preventDefault();

    // Фолбэк для статичной вёрстки без WordPress
    if (typeof window.mindcareAjax === "undefined") {
      if (statusEl) {
        statusEl.textContent = "Спасибо! Ваше сообщение отправлено. Мы свяжемся с вами в ближайшее время.";
      }
      form.reset();
      return;
    }

    const formData = new FormData(form);
    formData.append("action", "mindcare_submit_form");
    formData.append("nonce", window.mindcareAjax.nonce);

    if (submitBtn) submitBtn.disabled = true;
    if (statusEl) statusEl.textContent = "Отправка...";

    try {
      const response = await fetch(window.mindcareAjax.url, {
        method: "POST",
        body: formData,
      });
      const result = await response.json();

      if (result.success) {
        if (statusEl) statusEl.textContent = result.data.message;
        form.reset();
      } else if (statusEl) {
        statusEl.textContent = result.data?.message || "Ошибка при отправке формы.";
      }
    } catch {
      if (statusEl) {
        statusEl.textContent = "Ошибка сети. Проверьте подключение к интернету.";
      }
    } finally {
      if (submitBtn) submitBtn.disabled = false;
    }
  });
}
