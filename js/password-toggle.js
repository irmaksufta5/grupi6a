document.querySelectorAll(".password-toggle").forEach((button) => {
  button.addEventListener("click", () => {
    const passwordInput = document.getElementById(button.getAttribute("aria-controls"));
    const shouldShow = passwordInput.type === "password";

    passwordInput.type = shouldShow ? "text" : "password";
    button.textContent = shouldShow ? "Fshih" : "Shfaq";
    button.setAttribute("aria-pressed", String(shouldShow));
    button.setAttribute("aria-label", `${shouldShow ? "Fshih" : "Shfaq"} fjalëkalimin`);
  });
});
