<?php
header('Content-Type: application/json');

require_once __DIR__ . '/../../src/Database.php';
require_once __DIR__ . '/../../src/TicketRepository.php';

$repo = new TicketRepository(Database::getConnection());
$method = $_SERVER['REQUEST_METHOD'];

try {
    if ($method === 'POST') {
        $data = json_decode(file_get_contents('php://input'), true);
        $id = (int)($data['id'] ?? 0);
        $status = $data['status'] ?? '';

        if ($repo->updateStatus($id, $status)) {
            echo json_encode(['success' => true, 'message' => 'Status zaktualizowany']);
        } else {
            http_response_code(400);
            echo json_encode(['success' => false, 'error' => 'Nieprawidłowe dane']);
        }
    } elseif ($method === 'DELETE') {
        $id = (int)($_GET['id'] ?? 0);
        if ($repo->delete($id)) {
            echo json_encode(['success' => true, 'message' => 'Zgłoszenie usunięte']);
        } else {
            http_response_code(400);
            echo json_encode(['success' => false, 'error' => 'Nie udało się usunąć']);
        }
    } else {
        http_response_code(405);
        echo json_encode(['error' => 'Method Not Allowed']);
    }
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(['success' => false, 'error' => 'Błąd serwera']);
}