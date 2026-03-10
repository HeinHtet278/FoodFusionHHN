document.addEventListener("DOMContentLoaded", () => {
    const searchInput = document.querySelector(".filter-form input[name='search']");
    const typeSelect = document.querySelector(".filter-form select[name='type']");
    const eventSelect = document.querySelector(".filter-form select[name='event']");
    const resourceCards = document.querySelectorAll(".resource-card");

    // Function to filter cards
    const filterResources = () => {
        const searchValue = searchInput.value.toLowerCase();
        const typeValue = typeSelect.value.toLowerCase();
        const eventValue = eventSelect.value.toLowerCase();

        resourceCards.forEach(card => {
            const title = card.querySelector("h3").textContent.toLowerCase();
            const type = card.querySelector("p:nth-of-type(2)").textContent.toLowerCase();
            const event = card.querySelector("p:nth-of-type(1)").textContent.toLowerCase();

            let matchSearch = title.includes(searchValue);
            let matchType = typeValue === "" || type.includes(typeValue);
            let matchEvent = eventValue === "" || event.includes(eventValue);

            if (matchSearch && matchType && matchEvent) {
                card.style.display = "block";
            } else {
                card.style.display = "none";
            }
        });
    };

    // Event listeners
    if (searchInput) searchInput.addEventListener("input", filterResources);
    if (typeSelect) typeSelect.addEventListener("change", filterResources);
    if (eventSelect) eventSelect.addEventListener("change", filterResources);
});
