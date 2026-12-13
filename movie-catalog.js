const searchInput = document.querySelector("#movie-search");
const genreFilter = document.querySelector("#genre-filter");
const movieGrid = document.querySelector(".movie-grid");
const movieCards = [...movieGrid.querySelectorAll(".movie-card")];
const catalogCount = document.querySelector("#catalog-count");
const emptyMessage = document.createElement("p");

emptyMessage.className = "catalog-empty";
emptyMessage.textContent = "Nuk u gjet asnjë film. Provo një kërkim ose zhanër tjetër.";
emptyMessage.hidden = true;
movieGrid.append(emptyMessage);

function filterMovies() {
  const query = searchInput.value.trim().toLocaleLowerCase("sq");
  const selectedGenre = genreFilter.value;
  let visibleCount = 0;

  movieCards.forEach((card) => {
    const searchableText = card.textContent.toLocaleLowerCase("sq");
    const genre = card.querySelector(".poster-tag").textContent.trim().toLocaleLowerCase("sq");
    const matchesQuery = searchableText.includes(query);
    const matchesGenre = selectedGenre === "all" || genre === selectedGenre;
    const isVisible = matchesQuery && matchesGenre;

    card.hidden = !isVisible;
    if (isVisible) visibleCount += 1;
  });

  catalogCount.textContent = `${visibleCount} ${visibleCount === 1 ? "film" : "filma"}`;
  emptyMessage.hidden = visibleCount !== 0;
}

searchInput.addEventListener("input", filterMovies);
genreFilter.addEventListener("change", filterMovies);
filterMovies();
