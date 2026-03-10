document.addEventListener('DOMContentLoaded', function () {
    const loadMoreBtn = document.getElementById('loadMoreBtn');
    const eventsList = document.querySelector('.events-list');
    let offset = 5; // initial events already loaded on page
    const limit = 5;  // events per load

    if (loadMoreBtn) {
        loadMoreBtn.addEventListener('click', function () {
            fetch(`load_events.php?offset=${offset}&limit=${limit}`)
                .then(response => response.text())
                .then(data => {
                    if (data.trim() === '') {
                        loadMoreBtn.style.display = 'none';
                    } else {
                        eventsList.insertAdjacentHTML('beforeend', data);
                        offset += limit;
                    }
                })
                .catch(err => console.error('Error loading more events:', err));
        });
    }
});
