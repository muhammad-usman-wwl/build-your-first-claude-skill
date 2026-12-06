<?php
/**
 * QuickNotes API
 * Purpose: Route requests to the QuickNotes API endpoints.
 * Conventions: PDO prepared statements only; JSON in, JSON out.
 */
require __DIR__ . '/config.php';
require __DIR__ . '/endpoints/stats.php';

header('Content-Type: application/json');

$method = $_SERVER['REQUEST_METHOD'];
$path   = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);

// GET /stats — return the total notes and counts per tag
if ($method === 'GET' && $path === '/stats') {
    handleStats($pdo);
    exit;
}

// GET /notes — list all notes, newest first
if ($method === 'GET' && $path === '/notes') {
    $stmt = $pdo->query('SELECT id, title, body, tag, created_at FROM notes ORDER BY id DESC');
    echo json_encode(['notes' => $stmt->fetchAll()]);
    exit;
}

// POST /notes — create a note from a JSON body: {title, body, tag}
if ($method === 'POST' && $path === '/notes') {
    $data  = json_decode(file_get_contents('php://input'), true) ?: [];
    $title = trim($data['title'] ?? '');
    $body  = trim($data['body'] ?? '');
    $tag   = trim($data['tag'] ?? 'general');

    if ($title === '' || $body === '') {
        http_response_code(422);
        echo json_encode(['error' => 'title and body are required']);
        exit;
    }

    $stmt = $pdo->prepare('INSERT INTO notes (title, body, tag) VALUES (?, ?, ?)');
    $stmt->execute([$title, $body, $tag]);

    http_response_code(201);
    echo json_encode(['id' => (int) $pdo->lastInsertId(), 'title' => $title, 'tag' => $tag]);
    exit;
}

http_response_code(404);
echo json_encode(['error' => 'route not found']);
