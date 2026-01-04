const API = {
    async search(query) {
        const response = await fetch('/src/api/search.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ query })
        });
        return await response.json();
    },

    async getRecentMods() {
        const response = await fetch('/src/api/recent.php');
        return await response.json();
    },

    async toggleFavorite(modId) {
        const response = await fetch('/src/api/favorites.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ modId })
        });
        return await response.json();
    }
};
