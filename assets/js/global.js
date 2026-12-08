document.addEventListener("DOMContentLoaded", function () {
  const form = document.getElementById("homeRegistrationForm");

  if (!form) {
    return;
  }

  form.addEventListener("submit", function (event) {
    event.preventDefault();

    if (!form.checkValidity()) {
      form.reportValidity();
      return;
    }

    toastr.success("Pendaftaran berhasil dikirim.", "Pendaftaran Berhasil");

    form.reset();
  });
});

document.addEventListener("DOMContentLoaded", function () {
  const searchInput = document.getElementById("article-search");
  const categorySelect = document.getElementById("article-category");
  const searchButton = document.getElementById("article-search-button");
  const articleItems = document.querySelectorAll(".article-item");
  const emptyMessage = document.getElementById("article-empty");

  if (!searchButton) return;

  searchButton.addEventListener("click", function () {
    const keyword = searchInput.value.trim().toLowerCase();
    const category = categorySelect.value;
    let visibleCount = 0;

    articleItems.forEach(function (item) {
      const title = item.dataset.title;
      const itemCategory = item.dataset.category;

      const matchesKeyword = title.includes(keyword);
      const matchesCategory = !category || itemCategory === category;
      const isVisible = matchesKeyword && matchesCategory;

      item.classList.toggle("d-none", !isVisible);

      if (isVisible) visibleCount++;
    });

    emptyMessage.classList.toggle("d-none", visibleCount > 0);
  });
});

document.addEventListener("DOMContentLoaded", function () {
  const contactForm = document.getElementById("contactForm");

  if (contactForm) {
    contactForm.addEventListener("submit", function (e) {
      e.preventDefault();

      toastr.success(
        "Pesan Anda berhasil dikirim. Terima kasih telah menghubungi kami!",
        "Berhasil",
      );

      contactForm.reset();
    });
  }
});
