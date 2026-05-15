(() => {
  const roots = document.querySelectorAll("[data-blog-filters]");
  if (!roots.length) return;

  roots.forEach((root) => {
    const searchInput = root.querySelector("[data-blog-search]");
    const cards = Array.from(root.querySelectorAll("[data-article-card]"));
    const pills = Array.from(root.querySelectorAll("[data-blog-topic]"));
    const noResults = root.querySelector("[data-blog-no-results]");
    const pagination = root.querySelector(".navigation.pagination");
    let activeTopic = "all";

    const normalize = (value) => String(value || "").toLowerCase().trim();

    const applyFilters = () => {
      const query = normalize(searchInput?.value);
      let visibleCount = 0;

      cards.forEach((card) => {
        const category = normalize(card.getAttribute("data-article-category"));
        const searchTextNode = card.querySelector("[data-article-search-text]");
        const searchText = normalize(searchTextNode?.textContent);
        const topicMatch = activeTopic === "all" || category === activeTopic;
        const queryMatch = !query || searchText.includes(query);
        const isVisible = topicMatch && queryMatch;
        card.hidden = !isVisible;
        if (isVisible) visibleCount += 1;
      });

      if (noResults) {
        noResults.hidden = visibleCount > 0;
      }
      if (pagination) {
        pagination.hidden = visibleCount === 0;
      }
    };

    pills.forEach((pill) => {
      pill.addEventListener("click", () => {
        activeTopic = normalize(pill.getAttribute("data-blog-topic")) || "all";
        pills.forEach((node) => {
          node.classList.toggle("is-active", node === pill);
        });
        applyFilters();
      });
    });

    if (searchInput) {
      searchInput.addEventListener("input", applyFilters);
    }

    applyFilters();
  });
})();
