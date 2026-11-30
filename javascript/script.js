document.addEventListener("DOMContentLoaded", () => {
  const toggle = document.querySelector(".menu-toggle");
  const nav = document.querySelector("#main-nav");
  if (toggle && nav) {
    toggle.addEventListener("click", () => {
      const open = nav.classList.toggle("open");
      toggle.setAttribute("aria-expanded", String(open));
      toggle.textContent = open ? "✕" : "☰";
    });
    nav.querySelectorAll("a").forEach(link => link.addEventListener("click", () => {
      nav.classList.remove("open");
      toggle.setAttribute("aria-expanded", "false");
      toggle.textContent = "☰";
    }));
  }

  const dateInput = document.querySelector("#date");
  const form = document.querySelector("#reservation-form");
  const message = document.querySelector("#form-message");
  if (dateInput) {
    const today = new Date();
    const localToday = new Date(today.getTime() - today.getTimezoneOffset() * 60000)
      .toISOString().split("T")[0];
    dateInput.min = localToday;
  }

  if (form) {
    form.addEventListener("submit", event => {
      message.textContent = "";
      const name = form.elements.name.value.trim();
      const phone = form.elements.phone.value.trim();
      const date = form.elements.reservation_date.value;
      const guests = Number(form.elements.guests.value);
      const phonePattern = /^[+]?[\d\s()-]{9,20}$/;

      if (name.length < 2) {
        event.preventDefault();
        message.textContent = "Please enter your full name.";
        form.elements.name.focus();
      } else if (!phonePattern.test(phone)) {
        event.preventDefault();
        message.textContent = "Please enter a valid telephone number.";
        form.elements.phone.focus();
      } else if (!date || date < dateInput.min) {
        event.preventDefault();
        message.textContent = "Please select today or a future reservation date.";
        dateInput.focus();
      } else if (!Number.isInteger(guests) || guests < 1 || guests > 30) {
        event.preventDefault();
        message.textContent = "The number of guests must be between 1 and 30.";
        form.elements.guests.focus();
      }
    });
  }
});
