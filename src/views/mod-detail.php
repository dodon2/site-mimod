<section class="mod-detail">
    <div class="detail-container">
        <img src="<?php echo $mod['preview_image'] ?: '/public/images/textures/default_mod.png'; ?>" alt="<?php echo htmlspecialchars($mod['title']); ?>" class="detail-img">
        <div class="detail-info">
            <h1 class="neon-text"><?php echo htmlspecialchars($mod['title']); ?></h1>
            <p class="type">Type: <?php echo htmlspecialchars($mod['type']); ?></p>
            <p class="description"><?php echo nl2br(htmlspecialchars($mod['description'])); ?></p>
            <div class="stats">
                <span>Downloads: <?php echo $mod['downloads']; ?></span>
                <span>Rating: <?php echo $mod['rating']; ?>/5</span>
            </div>
            <div class="actions">
                <button class="btn-generate" onclick="window.location.href='/src/api/download.php?id=<?php echo $mod['id']; ?>'">DOWNLOAD MOD (.ZIP)</button>
            </div>
        </div>
    </div>
</section>
