<section class="catalog">
    <h1 class="neon-text">Mod Catalog</h1>
    
    <div class="filters">
        <a href="/catalog" class="filter-btn">All</a>
        <a href="/catalog?type=blocks" class="filter-btn">Blocks</a>
        <a href="/catalog?type=mobs" class="filter-btn">Mobs</a>
        <a href="/catalog?type=mechanics" class="filter-btn">Mechanics</a>
    </div>

    <div class="mod-grid">
        <?php if (empty($mods)): ?>
            <p>No mods found.</p>
        <?php else: ?>
            <?php foreach ($mods as $mod): ?>
                <div class="mod-card">
                    <a href="/mod?id=<?php echo $mod['id']; ?>">
                        <img src="<?php echo $mod['preview_image'] ?: '/public/images/textures/default_mod.png'; ?>" alt="<?php echo htmlspecialchars($mod['title']); ?>">
                    </a>
                    <h3><a href="/mod?id=<?php echo $mod['id']; ?>" style="color: inherit; text-decoration: none;"><?php echo htmlspecialchars($mod['title']); ?></a></h3>
                    <p><?php echo htmlspecialchars($mod['description']); ?></p>
                    <div class="card-footer">
                        <button class="btn-download" onclick="window.location.href='/src/api/download.php?id=<?php echo $mod['id']; ?>'">Download</button>
                        <button class="btn-favorite" data-id="<?php echo $mod['id']; ?>">❤️</button>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>
</section>
