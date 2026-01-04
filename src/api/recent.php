<?php
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../models/Mod.php';

header('Content-Type: application/json');

$db = Database::getInstance()->getConnection();
$modModel = new Mod($db);

$recentMods = $modModel->getAll(null, 'created_at', 'DESC');
// Limit to 8
$recentMods = array_slice($recentMods, 0, 8);

echo json_encode($recentMods);
