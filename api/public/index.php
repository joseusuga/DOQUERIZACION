<?php
require __DIR__ . '/../vendor/autoload.php';

use App\Middleware;
use App\Controllers\AuthController;
use App\Controllers\TasksController;

// CORS básico
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type, Authorization');
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
  http_response_code(204);
  exit;
}

header('Content-Type: application/json; charset=utf-8');

$uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
$method = $_SERVER['REQUEST_METHOD'];

function jsonBody() {
  $raw = file_get_contents('php://input');
  $data = json_decode($raw, true);
  return is_array($data) ? $data : [];
}

if ($uri === '/healthz') {
  echo json_encode(['status' => 'ok']);
  exit;
}

/* Auth */
if ($uri === '/api/auth/register' && $method === 'POST') {
  echo json_encode(AuthController::register(jsonBody()));
  exit;
}
if ($uri === '/api/auth/login' && $method === 'POST') {
  echo json_encode(AuthController::login(jsonBody()));
  exit;
}

/* Tasks (protegido) */
if (str_starts_with($uri, '/api/tasks')) {
  $payload = Middleware::requireAuth();
  $userId = (int)($payload['sub'] ?? 0);

  if ($uri === '/api/tasks' && $method === 'GET') {
    echo json_encode(TasksController::list($userId)); exit;
  }
  if ($uri === '/api/tasks' && $method === 'POST') {
    echo json_encode(TasksController::create($userId, jsonBody())); exit;
  }
  // /api/tasks/{id}
  $parts = explode('/', trim($uri, '/'));
  if (count($parts) === 3 && is_numeric($parts[2])) {
    $id = (int)$parts[2];
    if ($method === 'PUT') { echo json_encode(TasksController::update($userId, $id, jsonBody())); exit; }
    if ($method === 'DELETE') { echo json_encode(TasksController::delete($userId, $id)); exit; }
  }
}

http_response_code(404);
echo json_encode(['error' => 'Not Found']);
