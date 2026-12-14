const loginForm = document.querySelector("#login-form");
const loginStatus = document.querySelector("#login-status");

loginForm.addEventListener("submit", (event) => {
  event.preventDefault();
  loginStatus.textContent = "Kjo faqe demonstrimi nuk lidhet me llogari, ndaj hyrja nuk u krye.";
});
