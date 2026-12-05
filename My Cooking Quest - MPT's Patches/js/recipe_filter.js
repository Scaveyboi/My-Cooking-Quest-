document.addEventListener("DOMContentLoaded", () => {
  const searchInput = document.getElementById("recipeSearch");
  const clearBtn = document.getElementById("clearFilters");
  const noResultsMsg = document.getElementById("noResultsMessage");

  function filterRecipes() {
    const searchTerm = searchInput.value.toLowerCase().trim();
    
    // Queried dynamically so any newly added checkboxes work automatically
    const checkboxes = document.querySelectorAll(".tag-checkbox:checked");
    const selectedTags = Array.from(checkboxes).map((box) => box.value.toLowerCase());
    
    const recipes = document.querySelectorAll(".recipe");
    let visibleCount = 0;

    recipes.forEach((card) => {
      const cardText = card.textContent.toLowerCase();
      const cardTags = (card.dataset.tags || "").toLowerCase().split(/\s+/);

      const matchesSearch = cardText.includes(searchTerm);
      const matchesTags = selectedTags.every((tag) => cardTags.includes(tag));

      if (matchesSearch && matchesTags) {
        card.style.display = "flex";
        visibleCount++;
      } else {
        card.style.display = "none";
      }
    });

    // Show "No recipes match" if everything got filtered out
    if (noResultsMsg) {
      noResultsMsg.style.display = visibleCount === 0 ? "block" : "none";
    }
  }

  // Event delegation: listens on the whole sidebar so new inputs work automatically
  document.querySelector(".filter").addEventListener("input", filterRecipes);
  document.querySelector(".filter").addEventListener("change", filterRecipes);

  clearBtn.addEventListener("click", () => {
    searchInput.value = "";
    document.querySelectorAll(".tag-checkbox").forEach((box) => (box.checked = false));
    filterRecipes();
  });
});