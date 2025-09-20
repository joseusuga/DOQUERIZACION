<?php
namespace App;

use Firebase\JWT\JWT as FJWT;
use Firebase\JWT\Key;
use Dotenv\Dotenv;

class JWT {
  public static function encode(array $payload): string {
    $dotenv = Dotenv::createImmutable(__DIR__ . '/..');
    $dotenv->safeLoad();
    $secret = $_ENV['JWT_SECRET'] ?? 'dev_secret';
    $payload['iat'] = time();
    $payload['exp'] = time() + 86400; // 1 día
    return FJWT::encode($payload, $secret, 'HS256');
  }

  public static function decode(string $token): array {
    $dotenv = Dotenv::createImmutable(__DIR__ . '/..');
    $dotenv->safeLoad();
    $secret = $_ENV['JWT_SECRET'] ?? 'dev_secret';
    $decoded = FJWT::decode($token, new Key($secret, 'HS256'));
    return (array)$decoded;
  }
}
