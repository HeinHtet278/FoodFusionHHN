document.addEventListener("DOMContentLoaded", function () {
  console.log("footer.js loaded successfully ✅");

  // Add hover animation log (for fun or debug)
  const footerLinks = document.querySelectorAll(".footer-links a");

  footerLinks.forEach(link => {
    link.addEventListener("mouseenter", () => {
      console.log(`Hovered over: ${link.textContent}`);
    });
  });

  // Optional smooth scroll for policy/terms if on same page
  footerLinks.forEach(link => {
    link.addEventListener("click", (e) => {
      const href = link.getAttribute("href");
      if (href.startsWith("#")) {
        e.preventDefault();
        document.querySelector(href).scrollIntoView({ behavior: "smooth" });
      }
    });
  });
});
