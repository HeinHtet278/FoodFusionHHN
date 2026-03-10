document.addEventListener("DOMContentLoaded", function () {
    const form = document.getElementById("contactForm");
    const responseMessage = document.getElementById("response-message");

    form.addEventListener("submit", async (e) => {
        e.preventDefault();

        const formData = new FormData(form);

        const response = await fetch("Php/send_message.php", {
            method: "POST",
            body: formData
        });

        const text = await response.text();
        responseMessage.innerHTML = text;

        // Reset form after success
        form.reset();
    });
});
