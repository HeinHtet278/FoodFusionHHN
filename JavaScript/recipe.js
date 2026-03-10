document.addEventListener("DOMContentLoaded", () => {
  // Auto-submit filter form when any option changes
  const filterForm = document.querySelector(".filter-form");
  if (filterForm) {
    filterForm.addEventListener("change", () => filterForm.submit());
  }

  // Smooth fade-in animation for recipe cards
  const cards = document.querySelectorAll(".recipe-card");
  const observer = new IntersectionObserver(entries => {
    entries.forEach(entry => {
      if (entry.isIntersecting) {
        entry.target.classList.add("visible");
        observer.unobserve(entry.target);
      }
    });
  }, { threshold: 0.2 });

  cards.forEach(card => observer.observe(card));
});
