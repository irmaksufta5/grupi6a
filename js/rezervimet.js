const reservationForm = document.querySelector("#reservation-form");
const reservationStatus = document.querySelector("#form-status");
const dateInput = document.querySelector("#date");

const today = new Date();
const localToday = new Date(today.getTime() - today.getTimezoneOffset() * 60_000)
  .toISOString()
  .slice(0, 10);
dateInput.min = localToday;

reservationForm.addEventListener("submit", (event) => {
  event.preventDefault();
  reservationStatus.textContent = "Ky formular demonstrues nuk dërgon dhe nuk ruan rezervime.";
});
