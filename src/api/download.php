<?php
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../models/Mod.php';

$id = $_GET['id'] ?? null;

if (!$id) {
    die("ID required");
}

$db = Database::getInstance()->getConnection();
$modModel = new Mod($db);
$mod = $modModel->findById($id);

if (!$mod || !$mod['mod_file']) {
    die("Mod not found");
}

$filePath = UPLOADS_DIR . $mod['mod_file'];

if (!file_exists($filePath)) {
    die("File not found");
}

header('Content-Type: application/zip');
header('Content-Disposition: attachment; filename="' . $mod['mod_file'] . '"');
header('Content-Length: ' . filesize($filePath));
readfile($filePath);
exit;
