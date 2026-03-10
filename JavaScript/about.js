// Optional: if your header uses a mobile menu toggle
const menuToggle = document.getElementById("menu-toggle");
const navList = document.querySelector("nav ul");

if (menuToggle && navList) {
    menuToggle.addEventListener("click", () => {
        navList.classList.toggle("active");
    });
}
