export function initModals() {
  const triggers = document.querySelectorAll("[data-modal-open]");
  const dialogs = document.querySelectorAll("dialog.modal");

  if (!dialogs.length) return;

  const openModal = (dialog) => {
    if (!dialog || dialog.open) return;
    dialog.showModal();
    document.body.style.overflow = "hidden";
  };

  const closeModal = (dialog) => {
    if (!dialog || !dialog.open) return;
    dialog.close();
    document.body.style.overflow = "";
  };

  triggers.forEach((trigger) => {
    trigger.addEventListener("click", (event) => {
      event.preventDefault();
      const targetId = trigger.getAttribute("data-modal-open");
      const targetDialog = document.getElementById(targetId);
      openModal(targetDialog);
    });
  });

  dialogs.forEach((dialog) => {
    const closeButtons = dialog.querySelectorAll("[data-modal-close]");
    const form = dialog.querySelector("[data-modal-form]");
    const statusEl = dialog.querySelector("[data-modal-status]");
    const submitBtn = form?.querySelector('button[type="submit"]');

    closeButtons.forEach((btn) => {
      btn.addEventListener("click", () => closeModal(dialog));
    });

    dialog.addEventListener("click", (event) => {
      if (event.target === dialog) {
        closeModal(dialog);
      }
    });

    dialog.addEventListener("close", () => {
      document.body.style.overflow = "";
    });

    form?.addEventListener("submit", async (event) => {
      event.preventDefault();

      // Фолбэк для статичной вёрстки без WordPress
      if (typeof window.mindcareAjax === "undefined") {
        if (statusEl) {
          statusEl.textContent = "Заявка принята! Администратор свяжется с вами для подтверждения времени.";
        }
        form.reset();
        setTimeout(() => {
          if (statusEl) statusEl.textContent = "";
          closeModal(dialog);
        }, 2000);
        return;
      }

      const formData = new FormData(form);
      formData.append("action", "mindcare_submit_form");
      formData.append("nonce", window.mindcareAjax.nonce);

      if (submitBtn) submitBtn.disabled = true;
      if (statusEl) statusEl.textContent = "Отправка заявки...";

      try {
        const response = await fetch(window.mindcareAjax.url, {
          method: "POST",
          body: formData,
        });
        const result = await response.json();

        if (result.success) {
          if (statusEl) statusEl.textContent = result.data.message;
          form.reset();
          setTimeout(() => {
            if (statusEl) statusEl.textContent = "";
            closeModal(dialog);
          }, 2200);
        } else if (statusEl) {
          statusEl.textContent = result.data?.message || "Ошибка при отправке заявки.";
        }
      } catch {
        if (statusEl) {
          statusEl.textContent = "Ошибка сети. Попробуйте позже.";
        }
      } finally {
        if (submitBtn) submitBtn.disabled = false;
      }
    });
  });
}
