document.addEventListener("DOMContentLoaded", function () {
  const searchInput = document.getElementById("training-search");
  const searchButton = document.getElementById("training-search-button");
  const filters = document.querySelectorAll(".training-filter");
  const sections = document.querySelectorAll(".training-section");
  const noResult = document.getElementById("training-no-result");

  if (!searchInput || !searchButton || !noResult) {
    return;
  }

  const perPage = 10;
  const currentPages = {};
  let appliedKeyword = "";
  let appliedFilters = {};

  sections.forEach(function (section) {
    currentPages[section.dataset.section] = 1;
  });

  filters.forEach(function (filter) {
    appliedFilters[filter.dataset.filter] = "";
  });

  function normalize(value) {
    return String(value || "")
      .toLowerCase()
      .trim();
  }

  function getFilteredCards(section) {
    return Array.from(section.querySelectorAll(".training-card")).filter(
      function (card) {
        const title = normalize(card.dataset.title);
        const description = normalize(card.dataset.description);

        const matchesKeyword =
          appliedKeyword === "" ||
          title.includes(appliedKeyword) ||
          description.includes(appliedKeyword);

        const matchesCategory =
          !appliedFilters.category ||
          normalize(card.dataset.category) === appliedFilters.category;

        const matchesType =
          !appliedFilters.type ||
          normalize(card.dataset.type) === appliedFilters.type;

        const matchesMethod =
          !appliedFilters.method ||
          normalize(card.dataset.method) === appliedFilters.method;

        const matchesStatus =
          !appliedFilters.status ||
          normalize(card.dataset.status) === appliedFilters.status;

        return (
          matchesKeyword &&
          matchesCategory &&
          matchesType &&
          matchesMethod &&
          matchesStatus
        );
      },
    );
  }

  function createPageButton(label, active, disabled, onClick) {
    const li = document.createElement("li");
    li.className = "page-item";

    if (active) li.classList.add("active");
    if (disabled) li.classList.add("disabled");

    const button = document.createElement("button");
    button.type = "button";
    button.className = "page-link";
    button.textContent = label;

    if (!disabled) {
      button.addEventListener("click", onClick);
    }

    li.appendChild(button);

    return li;
  }

  function renderPagination(section, totalPages, currentPage) {
    const pagination = section.querySelector(".training-pagination");
    const list = pagination.querySelector(".pagination");

    list.innerHTML = "";

    if (totalPages <= 1) {
      pagination.classList.add("d-none");
      return;
    }

    pagination.classList.remove("d-none");

    const sectionId = section.dataset.section;

    list.appendChild(
      createPageButton("<", false, currentPage === 1, function () {
        currentPages[sectionId]--;
        render();
      }),
    );

    for (let page = 1; page <= totalPages; page++) {
      list.appendChild(
        createPageButton(page, page === currentPage, false, function () {
          currentPages[sectionId] = page;
          render();
        }),
      );
    }

    list.appendChild(
      createPageButton(">", false, currentPage === totalPages, function () {
        currentPages[sectionId]++;
        render();
      }),
    );
  }

  function render() {
    let totalResults = 0;

    sections.forEach(function (section) {
      const cards = Array.from(section.querySelectorAll(".training-card"));
      const filteredCards = getFilteredCards(section);
      const sectionId = section.dataset.section;

      totalResults += filteredCards.length;

      const totalPages = Math.ceil(filteredCards.length / perPage);

      const currentPage = Math.min(
        currentPages[sectionId] || 1,
        Math.max(totalPages, 1),
      );

      currentPages[sectionId] = currentPage;

      const start = (currentPage - 1) * perPage;
      const end = start + perPage;

      cards.forEach(function (card) {
        card.classList.add("d-none");
      });

      filteredCards.forEach(function (card, index) {
        if (index >= start && index < end) {
          card.classList.remove("d-none");
        }
      });

      section.classList.toggle("d-none", filteredCards.length === 0);

      renderPagination(section, totalPages, currentPage);
    });

    noResult.classList.toggle("d-none", totalResults > 0);
  }

  function applySearch() {
    appliedKeyword = normalize(searchInput.value);

    filters.forEach(function (filter) {
      appliedFilters[filter.dataset.filter] = normalize(filter.value);
    });

    sections.forEach(function (section) {
      currentPages[section.dataset.section] = 1;
    });

    render();
  }

  searchButton.addEventListener("click", applySearch);

  searchInput.addEventListener("keydown", function (event) {
    if (event.key === "Enter") {
      event.preventDefault();
      applySearch();
    }
  });

  render();
});
