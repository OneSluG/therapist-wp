export function initPhoneMask() {
  const phoneInputs = document.querySelectorAll('input[type="tel"]');
  if (!phoneInputs.length) return;

  const formatPhoneValue = (rawValue) => {
    let digits = rawValue.replace(/\D/g, "");
    if (!digits) return "";

    if (digits[0] === "8") {
      digits = "7" + digits.slice(1);
    } else if (digits[0] !== "7") {
      digits = "7" + digits;
    }

    digits = digits.slice(0, 11);

    let formatted = "+7";
    if (digits.length > 1) {
      formatted += " (" + digits.slice(1, 4);
    }
    if (digits.length >= 4) {
      formatted += ") " + digits.slice(4, 7);
    }
    if (digits.length >= 7) {
      formatted += "-" + digits.slice(7, 9);
    }
    if (digits.length >= 9) {
      formatted += "-" + digits.slice(9, 11);
    }

    return formatted;
  };

  const handleInput = (event) => {
    const input = event.target;
    const formatted = formatPhoneValue(input.value);
    input.value = formatted;

    // Валидация полноты номера (11 цифр -> 18 символов в маске)
    if (formatted.length > 0 && formatted.length < 18) {
      input.setCustomValidity("Введите полный номер телефона из 11 цифр");
    } else {
      input.setCustomValidity("");
    }
  };

  const handleFocus = (event) => {
    const input = event.target;
    if (!input.value) {
      input.value = "+7 (";
    }
  };

  const handleBlur = (event) => {
    const input = event.target;
    if (input.value === "+7 (" || input.value === "+7") {
      input.value = "";
      input.setCustomValidity("");
    }
  };

  const handleKeyDown = (event) => {
    const input = event.target;
    // Позволяем удалить префикс "+7 (" клавишей Backspace
    if (event.key === "Backspace" && input.value.length <= 4) {
      input.value = "";
      input.setCustomValidity("");
    }
  };

  phoneInputs.forEach((input) => {
    input.addEventListener("input", handleInput);
    input.addEventListener("focus", handleFocus);
    input.addEventListener("blur", handleBlur);
    input.addEventListener("keydown", handleKeyDown);
  });
}
