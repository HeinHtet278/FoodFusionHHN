document.addEventListener("DOMContentLoaded", () => {
  // ===== Smooth scroll to top when the page loads =====
  window.scrollTo({ top: 0, behavior: "smooth" });

  // ===== Fallback image if not found =====
  const img = document.querySelector(".recipe-image img");
  if (img) {
    img.addEventListener("error", () => {
      img.src = "../images/default.png";
    });
  }

  // ===== Highlight recipe info when hovered =====
  const infoBox = document.querySelector(".recipe-info");
  if (infoBox) {
    infoBox.addEventListener("mouseenter", () => {
      infoBox.style.boxShadow = "0 4px 12px rgba(0,0,0,0.1)";
      infoBox.style.transform = "scale(1.01)";
      infoBox.style.transition = "0.3s";
    });

    infoBox.addEventListener("mouseleave", () => {
      infoBox.style.boxShadow = "none";
      infoBox.style.transform = "scale(1)";
    });
  }

  // ===== Section fade-in animation on scroll =====
  const sections = document.querySelectorAll("section");
  const reveal = () => {
    const triggerBottom = window.innerHeight * 0.85;
    sections.forEach((sec) => {
      const boxTop = sec.getBoundingClientRect().top;
      if (boxTop < triggerBottom) {
        sec.style.opacity = "1";
        sec.style.transform = "translateY(0)";
      }
    });
  };

  // Initialize fade-in
  sections.forEach((sec) => {
    sec.style.opacity = "0";
    sec.style.transform = "translateY(20px)";
    sec.style.transition = "all 0.7s ease";
  });

  window.addEventListener("scroll", reveal);
  reveal();
});
