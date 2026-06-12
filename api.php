<?php
// =============================================
//  Whiteboard API – speichert verschlüsselte JSON-Daten
//  Ablegen in: /var/www/html/whiteboard/api.php
//  Rechte: data/ Ordner muss für www-data schreibbar sein
//  Author: einlemming
// =============================================

header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST');
header('Access-Control-Allow-Headers: Content-Type');

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    exit(0);
}

// Datei wo Daten gespeichert werden
define('DATA_FILE', __DIR__ . '/data/notes.enc');
define('DATA_DIR',  __DIR__ . '/data');

// data/ Ordner anlegen falls nicht vorhanden
if (!is_dir(DATA_DIR)) {
    mkdir(DATA_DIR, 0750, true);
    // .htaccess damit data/ nicht direkt abrufbar ist
    file_put_contents(DATA_DIR . '/.htaccess', "Deny from all\n");
}

$action = $_GET['action'] ?? '';

switch ($action) {
    case 'load':
        if (file_exists(DATA_FILE)) {
            $content = file_get_contents(DATA_FILE);
            echo json_encode(['status' => 'ok', 'data' => trim($content)]);
        } else {
            echo json_encode(['status' => 'ok', 'data' => '']);
        }
        break;

    case 'save':
        $body = file_get_contents('php://input');
        $payload = json_decode($body, true);
        if (!isset($payload['data'])) {
            http_response_code(400);
            echo json_encode(['status' => 'error', 'message' => 'No data']);
            break;
        }
        // Nur base64-Zeichen erlaubt (Sicherheitscheck)
        if (!preg_match('/^[A-Za-z0-9+\/=]+$/', $payload['data'])) {
            http_response_code(400);
            echo json_encode(['status' => 'error', 'message' => 'Invalid data format']);
            break;
        }
        file_put_contents(DATA_FILE, $payload['data'], LOCK_EX);
        echo json_encode(['status' => 'ok']);
        break;

    default:
        http_response_code(404);
        echo json_encode(['status' => 'error', 'message' => 'Unknown action']);
}
