document.addEventListener('DOMContentLoaded', () => {
    const searchForm = document.getElementById('search-form');
    if (searchForm) {
        searchForm.addEventListener('submit', async (e) => {
            e.preventDefault();
            const query = document.getElementById('search-input').value;
            const btn = searchForm.querySelector('button');
            
            btn.disabled = true;
            btn.innerText = 'GENERATING...';
            
            try {
                const result = await API.search(query);
                UI.displayResults(result);
            } catch (err) {
                console.error(err);
                alert('An error occurred during generation.');
            } finally {
                btn.disabled = false;
                btn.innerText = 'GENERATE';
            }
        });
    }

    const exampleLinks = document.querySelectorAll('.example-link');
    exampleLinks.forEach(link => {
        link.addEventListener('click', () => {
            document.getElementById('search-input').value = link.dataset.query;
            searchForm.dispatchEvent(new Event('submit'));
        });
    });
});
