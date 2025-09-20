<?php
require __DIR__ . '/../vendor/autoload.php';

$dotenv = Dotenv\Dotenv::createImmutable(__DIR__ . '/..');
$dotenv->safeLoad();

$dsn = sprintf('mysql:host=%s;port=%s;dbname=%s;charset=utf8mb4',
    $_ENV['DB_HOST'] ?? 'db',
    $_ENV['DB_PORT'] ?? '3306',
    $_ENV['DB_NAME'] ?? 'appdb'
);
$user = $_ENV['DB_USER'] ?? 'app';
$pass = $_ENV['DB_PASS'] ?? 'app';

$pdo = new PDO($dsn, $user, $pass, [
  PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
  PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
]);

// Usuario seed
$email = 'seed@example.com';
$check = $pdo->prepare('SELECT id FROM users WHERE email=?');
$check->execute([$email]);
if (!$check->fetch()) {
  $hash = password_hash('seed123', PASSWORD_BCRYPT);
  $stmt = $pdo->prepare('INSERT INTO users (email, password, name) VALUES (?,?,?)');
  $stmt->execute([$email, $hash, 'Usuario Seed']);
  $userId = (int)$pdo->lastInsertId();

  // Tareas iniciales
  $pdo->prepare('INSERT INTO tasks (title, user_id) VALUES (?,?)')->execute(['Aprender Docker Compose', $userId]);
  $pdo->prepare('INSERT INTO tasks (title, user_id) VALUES (?,?)')->execute(['Construir API PHP con JWT', $userId]);

  echo "Seed creado: $email / seed123\n";
} else {
  echo "Seed ya existía\n";
}
