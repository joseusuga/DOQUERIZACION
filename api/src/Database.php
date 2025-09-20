<?php
namespace App;

use PDO;
use Dotenv\Dotenv;

class Database {
  private static ?PDO $pdo = null;

  public static function conn(): PDO {
    if (self::$pdo === null) {
      $dotenv = Dotenv::createImmutable(__DIR__ . '/..');
      $dotenv->safeLoad();
      $dsn = sprintf('mysql:host=%s;port=%s;dbname=%s;charset=utf8mb4',
        $_ENV['DB_HOST'] ?? 'db',
        $_ENV['DB_PORT'] ?? '3306',
        $_ENV['DB_NAME'] ?? 'appdb'
      );
      $user = $_ENV['DB_USER'] ?? 'app';
      $pass = $_ENV['DB_PASS'] ?? 'app';
      self::$pdo = new PDO($dsn, $user, $pass, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
      ]);
    }
    return self::$pdo;
  }
}
