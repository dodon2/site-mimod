<?php
session_start();
require_once __DIR__ . '/../../config/database.php';

header('Content-Type: application/json');

if (!isset($_SESSION['user_id'])) {
    echo json_encode(['error' => 'Login required']);
    exit;
}

$data = json_decode(file_get_contents('php://input'), true);
$modId = $data['modId'] ?? null;
$userId = $_SESSION['user_id'];

if (!$modId) {
    echo json_encode(['error' => 'Mod ID required']);
    exit;
}

$db = Database::getInstance()->getConnection();

// Check if already favorite
$stmt = $db->prepare("SELECT id FROM favorites WHERE user_id = ? AND mod_id = ?");
$stmt->execute([$userId, $modId]);
$exists = $stmt->fetch();

if ($exists) {
    $stmt = $db->prepare("DELETE FROM favorites WHERE user_id = ? AND mod_id = ?");
    $stmt->execute([$userId, $modId]);
    echo json_encode(['status' => 'removed']);
} else {
    $stmt = $db->prepare("INSERT INTO favorites (user_id, mod_id) VALUES (?, ?)");
    $stmt->execute([$userId, $modId]);
    echo json_encode(['status' => 'added']);
}
