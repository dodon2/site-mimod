const UI = {
    renderModCard(mod) {
        return `
            <div class="mod-card">
                <a href="/mod?id=${mod.id}">
                    <img src="${mod.preview_image || '/public/images/textures/default_mod.png'}" alt="${mod.title}">
                </a>
                <h3><a href="/mod?id=${mod.id}" style="color: inherit; text-decoration: none;">${mod.title}</a></h3>
                <p>${mod.description}</p>
                <div class="card-footer">
                    <button class="btn-download" onclick="window.location.href='/src/api/download.php?id=${mod.id}'">Download</button>
                    <button class="btn-favorite" data-id="${mod.id}">❤️</button>
                </div>
            </div>
        `;
    },

    displayResults(results) {
        const container = document.getElementById('results-container');
        if (results && results.id) {
            container.innerHTML = '<h2>Generated Mod:</h2>' + this.renderModCard(results);
        } else {
            container.innerHTML = '<p>Generation failed. Try again.</p>';
        }
    },

    displayRecentMods(mods) {
        const grid = document.getElementById('recent-mods-grid');
        if (grid && mods) {
            grid.innerHTML = mods.map(mod => this.renderModCard(mod)).join('');
        }
    }
};
