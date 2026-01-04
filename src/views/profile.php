<section class="profile">
    <h1 class="neon-text">User Profile: <?php echo htmlspecialchars($_SESSION['username']); ?></h1>
    
    <div class="profile-tabs">
        <button class="tab-btn active" data-tab="history">History</button>
        <button class="tab-btn" data-tab="favorites">Favorites</button>
    </div>

    <div id="profile-content">
        <div class="tab-content" id="history">
            <h2>Your Queries</h2>
            <ul class="query-list">
                <?php foreach ($queries as $query): ?>
                    <li>
                        <strong><?php echo htmlspecialchars($query['search_query']); ?></strong> 
                        -> <?php echo $query['title'] ? htmlspecialchars($query['title']) : 'Failed'; ?>
                        (<?php echo $query['created_at']; ?>)
                    </li>
                <?php endforeach; ?>
            </ul>
        </div>
    </div>
</section>
