<?php
session_start();
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../models/Mod.php';
require_once __DIR__ . '/../models/Query.php';
require_once __DIR__ . '/../services/AIModGenerator.php';
require_once __DIR__ . '/../services/ModService.php';
require_once __DIR__ . '/../controllers/SearchController.php';

header('Content-Type: application/json');

$data = json_decode(file_get_contents('php://input'), true);
$query = $data['query'] ?? '';

if (!$query) {
    echo json_encode(['error' => 'Query is required']);
    exit;
}

$db = Database::getInstance()->getConnection();
$modModel = new Mod($db);
$queryModel = new Query($db);
$aiGenerator = new AIModGenerator(AI_API_KEY, AI_API_URL);
$modService = new ModService();

$searchController = new SearchController($aiGenerator, $modModel, $queryModel, $modService);

// For demo, we use a guest user ID if not logged in
$userId = $_SESSION['user_id'] ?? 1; 

$result = $searchController->handleSearch($query, $userId);

echo json_encode($result);
