const registrationForm = document.querySelector("#registration-form");
const passwordInput = document.querySelector("#password");
const confirmPasswordInput = document.querySelector("#confirm-password");
const registrationStatus = document.querySelector("#registration-status");

function validatePasswordMatch() {
  const mismatch = confirmPasswordInput.value && passwordInput.value !== confirmPasswordInput.value;
  confirmPasswordInput.setCustomValidity(mismatch ? "Fjalëkalimet nuk përputhen." : "");
}

passwordInput.addEventListener("input", validatePasswordMatch);
confirmPasswordInput.addEventListener("input", validatePasswordMatch);

registrationForm.addEventListener("submit", (event) => {
  event.preventDefault();
  registrationStatus.textContent = "Regjistrimi është vetëm demonstrim; të dhënat nuk u ruajtën.";
});
