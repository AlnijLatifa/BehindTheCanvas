document.addEventListener("DOMContentLoaded", () => {
  const searchInput = document.getElementById("searchInput");
  const filterButtons = document.querySelectorAll(".filter-btn");
  const cards = document.querySelectorAll(".painting-card");
  const noResultsMsg = document.getElementById("noResultsMsg");

  // Only run gallery logic on pages that have the search bar and painting cards
  if (!searchInput || cards.length === 0) return;

  let activeCategory = "all";

  // Helper to remove accents (e.g., "Stańczyk" -> "stanczyk") so search always matches
  function normalizeText(text) {
    return (text || "")
      .toLowerCase()
      .normalize("NFD")
      .replace(/[\u0300-\u036f]/g, "")
      .trim();
  }

  function filterPaintings() {
    const query = normalizeText(searchInput.value);
    let visibleCount = 0;

    cards.forEach((card) => {
      const category = (card.dataset.category || "").toLowerCase();
      const title = normalizeText(card.dataset.title);
      const artist = normalizeText(card.dataset.artist);

      const matchesCategory =
        activeCategory === "all" || category === activeCategory.toLowerCase();
      const matchesSearch =
        title.includes(query) ||
        artist.includes(query) ||
        category.includes(query);

      if (matchesCategory && matchesSearch) {
        card.style.display = "";
        visibleCount++;
      } else {
        card.style.display = "none";
      }
    });

    if (noResultsMsg) {
      noResultsMsg.style.display = visibleCount === 0 ? "block" : "none";
    }
  }

  // Filter live as the user types in the search box
  searchInput.addEventListener("input", filterPaintings);

  // Filter when a category button is clicked
  filterButtons.forEach((btn) => {
    btn.addEventListener("click", () => {
      filterButtons.forEach((b) => b.classList.remove("active"));
      btn.classList.add("active");
      activeCategory = btn.dataset.category || "all";
      filterPaintings();
    });
  });
});