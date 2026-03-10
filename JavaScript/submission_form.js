// Image preview script
function previewImage(event) {
  const reader = new FileReader();
  reader.onload = function () {
    const output = document.getElementById("preview-image");
    output.src = reader.result;
  };
  reader.readAsDataURL(event.target.files[0]);
}

// Subtle UX improvements
document.addEventListener("DOMContentLoaded", () => {
  const inputs = document.querySelectorAll(".data-input, .cook-diff, textarea, select");
  inputs.forEach(input => {
    input.addEventListener("focus", () => input.parentElement.classList.add("active"));
    input.addEventListener("blur", () => input.parentElement.classList.remove("active"));
  });
});
