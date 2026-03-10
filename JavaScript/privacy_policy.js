// ===== Smooth Scroll for Internal Links =====
document.addEventListener("DOMContentLoaded", () => {
  const links = document.querySelectorAll("a[href^='#']");

  links.forEach(link => {
    link.addEventListener("click", (e) => {
      e.preventDefault();
      const targetId = link.getAttribute("href");
      const target = document.querySelector(targetId);
      if (target) {
        window.scrollTo({
          top: target.offsetTop - 80,
          behavior: "smooth"
        });
      }
    });
  });
});

// ===== Scroll Reveal Animation =====
window.addEventListener("scroll", () => {
  const sections = document.querySelectorAll(".privacy-policy .content h2, .privacy-policy .content p, .privacy-policy .content ul");
  sections.forEach(el => {
    const position = el.getBoundingClientRect().top;
    const windowHeight = window.innerHeight;

    if (position < windowHeight - 100) {
      el.classList.add("visible");
    }
  });
});

// ===== Add CSS Animation via JS =====
const style = document.createElement("style");
style.textContent = `
  .privacy-policy .content h2,
  .privacy-policy .content p,
  .privacy-policy .content ul {
    opacity: 0;
    transform: translateY(25px);
    transition: all 0.6s ease;
  }

  .privacy-policy .content .visible {
    opacity: 1;
    transform: translateY(0);
  }
`;
document.head.appendChild(style);
