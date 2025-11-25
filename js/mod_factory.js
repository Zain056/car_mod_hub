let currentSort = 'recent';
let currentSearch = '';

function loadModifications() {
    const container = document.getElementById('modsContainer');
    if (!container) return;

    const params = new URLSearchParams();
    if (currentSort) params.append('sort', currentSort);
    if (currentSearch) params.append('search', currentSearch);

    container.innerHTML = '<p>Loading modifications...</p>';

    fetch('php/routes/get_mods.php?' + params.toString())
        .then(response => response.text())
        .then(html => {
            container.innerHTML = html || '<p>No modifications found.</p>';
        })
        .catch(err => {
            console.error(err);
            container.innerHTML = '<p>Error loading modifications.</p>';
        });
}

// Small debounce so we don't send a request on every keystroke instantly
function debounce(fn, delay) {
    let timer = null;
    return function (...args) {
        clearTimeout(timer);
        timer = setTimeout(() => fn.apply(this, args), delay);
    };
}

document.addEventListener('DOMContentLoaded', () => {
    const searchInput = document.getElementById('modSearch');
    const sortSelect = document.getElementById('sortSelect');

    if (searchInput) {
        searchInput.addEventListener('input', debounce((e) => {
            currentSearch = e.target.value.trim();
            loadModifications();
        }, 300)); // 300ms delay
    }

    if (sortSelect) {
        sortSelect.addEventListener('change', (e) => {
            currentSort = e.target.value;
            loadModifications();
        });
    }

    // Initial load
    loadModifications();
});