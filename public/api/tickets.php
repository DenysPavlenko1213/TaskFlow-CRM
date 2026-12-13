<?php
header('Content-Type: application/json');

require_once __DIR__ . '/../../src/Database.php';
require_once __DIR__ . '/../../src/TicketRepository.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['error' => 'Method Not Allowed']);
    exit;
}

$data = json_decode(file_get_contents('php://input'), true);
$id = (int)($data['id'] ?? 0);
$status = $data['status'] ?? '';

try {
    $repo = new TicketRepository(Database::getConnection());
    $updated = $repo->updateStatus($id, $status);

    if ($updated) {
        echo json_encode(['success' => true, 'message' => 'Status zaktualizowany']);
    } else {
        http_response_code(400);
        echo json_encode(['success' => false, 'error' => 'Nieprawidłowe dane']);
    }
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(['success' => false, 'error' => 'Błąd serwera']);
}