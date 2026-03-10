document.addEventListener("DOMContentLoaded", () => {
      const joinBtn = document.getElementById("joinBtn");
      const modal = document.getElementById("joinModal");
      const closeBtn = modal.querySelector(".close");
      const showPasswords = document.getElementById("showPasswords");
      const pw1 = document.getElementById("password");
      const pw2 = document.getElementById("confirmPassword");

      // OPEN modal
      joinBtn.addEventListener("click", () => {
        modal.classList.add("show");
        modal.setAttribute("aria-hidden", "false");
        // trap focus not implemented here; keep simple
      });

      // CLOSE modal - click X
      closeBtn.addEventListener("click", () => {
        modal.classList.remove("show");
        modal.setAttribute("aria-hidden", "true");
      });

      // CLOSE modal - click outside content
      modal.addEventListener("click", (e) => {
        if (e.target === modal) {
          modal.classList.remove("show");
          modal.setAttribute("aria-hidden", "true");
        }
      });

      // Show/hide passwords
      showPasswords.addEventListener("change", () => {
        const type = showPasswords.checked ? "text" : "password";
        pw1.type = pw2.type = type;
      });

      // Allow ESC to close modal
      document.addEventListener("keydown", (e) => {
        if (e.key === "Escape" && modal.classList.contains("show")) {
          modal.classList.remove("show");
          modal.setAttribute("aria-hidden", "true");
        }
      });
    });


// ===== Carousel =====
document.addEventListener("DOMContentLoaded", () => {
  let slideIndex = 0;
  const slides = document.getElementsByClassName("carousel-slide");
  const dots = document.getElementsByClassName("dot");
  const prevBtn = document.querySelector(".prev");
  const nextBtn = document.querySelector(".next");

  if (slides.length > 0) showSlides();

  function showSlides() {
    for (let i = 0; i < slides.length; i++) slides[i].style.display = "none";
    for (let i = 0; i < dots.length; i++) dots[i].classList.remove("active");

    slideIndex++;
    if (slideIndex > slides.length) slideIndex = 1;

    slides[slideIndex - 1].style.display = "block";
    dots[slideIndex - 1].classList.add("active");
    setTimeout(showSlides, 4000);
  }

  if (prevBtn && nextBtn) {
    prevBtn.addEventListener("click", () => changeSlide(-1));
    nextBtn.addEventListener("click", () => changeSlide(1));
  }

  function changeSlide(n) {
    slideIndex += n - 1;
    if (slideIndex < 0) slideIndex = slides.length - 1;
    if (slideIndex >= slides.length) slideIndex = 0;
    for (let i = 0; i < slides.length; i++) slides[i].style.display = "none";
    for (let i = 0; i < dots.length; i++) dots[i].classList.remove("active");
    slides[slideIndex].style.display = "block";
    dots[slideIndex].classList.add("active");
  }

  // ===== Cookie Consent =====
  const cookieBox = document.getElementById("cookieConsent");
  const acceptBtn = document.getElementById("acceptCookies");

  if (cookieBox && acceptBtn) {
    if (!localStorage.getItem("cookiesAccepted")) {
      cookieBox.style.display = "block";
    }
    acceptBtn.addEventListener("click", () => {
      localStorage.setItem("cookiesAccepted", "true");
      cookieBox.style.display = "none";
    });
  }
});


// ===== Manual Controls =====
document.querySelector(".prev").addEventListener("click", () => changeSlide(-1));
document.querySelector(".next").addEventListener("click", () => changeSlide(1));

function changeSlide(n) {
  slideIndex += n - 1; // adjust index
  if (slideIndex < 0) slideIndex = slides.length - 1;
  if (slideIndex >= slides.length) slideIndex = 0;
  for (let i = 0; i < slides.length; i++) slides[i].style.display = "none";
  for (let i = 0; i < dots.length; i++) dots[i].classList.remove("active");
  slides[slideIndex].style.display = "block";
  dots[slideIndex].classList.add("active");
}

// ===== Cookie Consent =====
const cookieBox = document.getElementById("cookieConsent");
const acceptBtn = document.getElementById("acceptCookies");

if (!localStorage.getItem("cookiesAccepted")) {
  cookieBox.style.display = "block";
}

acceptBtn.addEventListener("click", () => {
  localStorage.setItem("cookiesAccepted", "true");
  cookieBox.style.display = "none";
});
document.addEventListener("DOMContentLoaded", function () {
  const menuToggle = document.getElementById("menu-toggle");
  const navbar = document.querySelector(".navbar");

  // Toggle menu visibility (mobile)
  menuToggle.addEventListener("click", () => {
    navbar.classList.toggle("active");
  });

  // Automatically close the mobile menu when switching to desktop
  window.addEventListener("resize", () => {
    if (window.innerWidth > 768) {
      navbar.classList.remove("active");
    }
  });

  // Optional: Close the mobile menu when clicking a link
  const navLinks = document.querySelectorAll(".navbar ul li a");
  navLinks.forEach(link => {
    link.addEventListener("click", () => {
      if (window.innerWidth <= 768) {
        navbar.classList.remove("active");
      }
    });
  });
});


