
document.addEventListener("DOMContentLoaded", function () {
  console.log("form.js loaded");

  // Handle "Show Password" toggle
  document.querySelectorAll(".toggle-password").forEach((toggle) => {
    const form = toggle.closest("form");
    const pwdFields = form.querySelectorAll(".pwd-field");

    toggle.addEventListener("change", () => {
      pwdFields.forEach((field) => {
        field.type = toggle.checked ? "text" : "password";
      });
    });
  });

  // Handle "I'm not a robot" check
  document.querySelectorAll("form").forEach((form) => {
    form.addEventListener("submit", (e) => {
      const robotCheck = form.querySelector(".robot-check");
      if (robotCheck && !robotCheck.checked) {
        alert("Please confirm that you are not a robot.");
        e.preventDefault();
      }
    });
  });
});

