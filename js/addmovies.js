const movieForm = document.querySelector("#movie-form");
const formStatus = document.querySelector("#form-status");

movieForm.addEventListener("submit", (event) => {
  event.preventDefault();
  formStatus.textContent = "Kjo është faqe demonstrimi; filmi nuk u ruajt në katalog.";
});
