<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $title ?? 'Minecraft AI Mod Generator'; ?></title>
    <link rel="stylesheet" href="/public/css/style.css">
    <link rel="stylesheet" href="/public/css/animations.css">
    <?php if (isset($extra_css)) foreach($extra_css as $css): ?>
        <link rel="stylesheet" href="/public/css/<?php echo $css; ?>">
    <?php endforeach; ?>
</head>
<body class="voxel-bg">
    <header>
        <nav>
            <div class="logo neon-text">MC AI MODS</div>
            <ul>
                <li><a href="/">Home</a></li>
                <li><a href="/catalog">Catalog</a></li>
                <?php if (isset($_SESSION['user_id'])): ?>
                    <li><a href="/profile">Profile</a></li>
                    <li><a href="/logout">Logout</a></li>
                <?php else: ?>
                    <li><a href="/login">Login</a></li>
                <?php endif; ?>
            </ul>
        </nav>
    </header>

    <main>
        <?php echo $content; ?>
    </main>

    <footer>
        <p>&copy; 2024 Minecraft AI Mod Generator. All rights reserved.</p>
    </footer>

    <script src="/public/js/main.js"></script>
    <?php if (isset($extra_js)) foreach($extra_js as $js): ?>
        <script src="/public/js/<?php echo $js; ?>"></script>
    <?php endforeach; ?>
</body>
</html>
