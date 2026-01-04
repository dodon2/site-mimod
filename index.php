<?php
session_start();

require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/src/models/Mod.php';
require_once __DIR__ . '/src/models/User.php';

$request = $_SERVER['REQUEST_URI'];
$basePath = '';

// Simple routing
switch (strtok($request, '?')) {
    case '/':
    case '/index.php':
        $title = 'MC AI MODS - Create Your Own Minecraft Mod';
        $extra_css = ['hero.css', 'cards.css'];
        $extra_js = ['api.js', 'ui.js', 'search.js'];
        
        // Fetch recent mods for the hero page
        $db = Database::getInstance()->getConnection();
        $modModel = new Mod($db);
        $recentMods = $modModel->getAll(null, 'created_at', 'DESC');
        $recentMods = array_slice($recentMods, 0, 8);

        ob_start();
        include __DIR__ . '/src/views/hero.php';
        $content = ob_get_clean();
        
        // Add a bit of script to load recent mods on page load
        $extra_js_inline = "<script>UI.displayRecentMods(" . json_encode($recentMods) . ");</script>";
        $content .= $extra_js_inline;

        include __DIR__ . '/src/views/layout.php';
        break;

    case '/catalog':
        $title = 'MC AI MODS - Catalog';
        $extra_css = ['cards.css'];
        $extra_js = ['api.js', 'ui.js'];

        $db = Database::getInstance()->getConnection();
        $modModel = new Mod($db);
        $mods = $modModel->getAll();

        ob_start();
        include __DIR__ . '/src/views/catalog.php';
        $content = ob_get_clean();
        include __DIR__ . '/src/views/layout.php';
        break;

    case '/mod':
        $id = $_GET['id'] ?? null;
        if (!$id) {
            header('Location: /catalog');
            exit;
        }
        $db = Database::getInstance()->getConnection();
        $modModel = new Mod($db);
        $mod = $modModel->findById($id);
        if (!$mod) {
            header('Location: /catalog');
            exit;
        }
        $title = 'MC AI MODS - ' . $mod['title'];
        ob_start();
        include __DIR__ . '/src/views/mod-detail.php';
        $content = ob_get_clean();
        include __DIR__ . '/src/views/layout.php';
        break;

    case '/profile':
        if (!isset($_SESSION['user_id'])) {
            header('Location: /login');
            exit;
        }
        $title = 'MC AI MODS - Profile';
        $db = Database::getInstance()->getConnection();
        require_once __DIR__ . '/src/models/Query.php';
        $queryModel = new Query($db);
        $queries = $queryModel->getByUser($_SESSION['user_id']);

        ob_start();
        include __DIR__ . '/src/views/profile.php';
        $content = ob_get_clean();
        include __DIR__ . '/src/views/layout.php';
        break;

    case '/login':
        $title = 'MC AI MODS - Login';
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $db = Database::getInstance()->getConnection();
            require_once __DIR__ . '/src/controllers/UserController.php';
            $userController = new UserController(new User($db));
            if ($userController->login($_POST['username'], $_POST['password'])) {
                header('Location: /profile');
                exit;
            } else {
                $error = "Invalid credentials";
            }
        }
        ob_start();
        include __DIR__ . '/src/views/login.php';
        $content = ob_get_clean();
        include __DIR__ . '/src/views/layout.php';
        break;

    case '/register':
        $title = 'MC AI MODS - Register';
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $db = Database::getInstance()->getConnection();
            require_once __DIR__ . '/src/controllers/UserController.php';
            $userController = new UserController(new User($db));
            $userController->register($_POST['username'], $_POST['email'], $_POST['password']);
            header('Location: /login');
            exit;
        }
        ob_start();
        include __DIR__ . '/src/views/register.php';
        $content = ob_get_clean();
        include __DIR__ . '/src/views/layout.php';
        break;

    case '/logout':
        session_destroy();
        header('Location: /');
        exit;
        break;

    default:
        http_response_code(404);
        echo "404 Not Found";
        break;
}
