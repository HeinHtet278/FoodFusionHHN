document.addEventListener("DOMContentLoaded", () => {
  // Animate cards on load
  const cards = document.querySelectorAll(".cookbook-card");
  cards.forEach((card, index) => {
    setTimeout(() => card.classList.add("fade-in"), index * 150);
  });

  // Smooth scroll to top when filter changes
  const filterForm = document.querySelector(".filter-form");
  if (filterForm) {
    filterForm.addEventListener("change", () => {
      window.scrollTo({ top: 0, behavior: "smooth" });
    });
  }
});
