<section class="hero">
    <h1 class="neon-text">Create Your Minecraft Mod</h1>
    <div class="search-container">
        <form id="search-form">
            <input type="text" id="search-input" name="query" placeholder="Describe your mod..." required>
            <button type="submit" class="btn-generate">GENERATE</button>
        </form>
    </div>
    <div class="examples">
        <span>Examples:</span>
        <button class="example-link" data-query="Mods with blocks">Mods with blocks</button>
        <button class="example-link" data-query="Mods with mobs">Mods with mobs</button>
        <button class="example-link" data-query="Mechanics">Mechanics</button>
    </div>

    <div id="results-container">
        <!-- Results will be loaded here via AJAX -->
    </div>

    <section class="recent-mods">
        <h2>Recent Mods</h2>
        <div class="mod-grid" id="recent-mods-grid">
            <!-- Recent mods will be loaded here -->
        </div>
    </section>
</section>
