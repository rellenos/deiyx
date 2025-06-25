<?php
session_start();
header('Content-Type: application/json');

if (!isset($_SESSION['logged_in']) || $_SESSION['logged_in'] !== true) {
    echo json_encode(['success' => false, 'error' => 'No autorizado']);
    exit;
}

require '../db.php';

$section_id = intval($_POST['section_id'] ?? 0);
$name = trim($_POST['name'] ?? '');
$url = trim($_POST['url'] ?? '');

if ($section_id > 0 && $name !== '' && $url !== '') {
    // Opcional: validar URL con filter_var
    if (!filter_var($url, FILTER_VALIDATE_URL)) {
        echo json_encode(['success' => false, 'error' => 'URL inválida']);
        exit;
    }

    $stmt = $pdo->prepare("INSERT INTO links (section_id, name, url) VALUES (?, ?, ?)");
    $stmt->execute([$section_id, $name, $url]);

    echo json_encode(['success' => true]);
} else {
    echo json_encode(['success' => false, 'error' => 'Todos los campos son obligatorios']);
}
