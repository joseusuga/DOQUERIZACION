<?php
namespace App\Controllers;

use App\Database;
use App\JWT;

class AuthController {
  public static function register(array $body) {
    $email = $body['email'] ?? null;
    $password = $body['password'] ?? null;
    $name = $body['name'] ?? null;
    if (!$email || !$password) {
      http_response_code(400);
      return ['error' => 'email y password son requeridos'];
    }
    $pdo = Database::conn();
    $stmt = $pdo->prepare('SELECT id FROM users WHERE email=?');
    $stmt->execute([$email]);
    if ($stmt->fetch()) {
      http_response_code(409);
      return ['error' => 'El email ya está registrado'];
    }

    $hash = password_hash($password, PASSWORD_BCRYPT);
    $stmt = $pdo->prepare('INSERT INTO users (email, password, name) VALUES (?,?,?)');
    $stmt->execute([$email, $hash, $name]);
    $id = (int)$pdo->lastInsertId();

    return ['id' => $id, 'email' => $email, 'name' => $name];
  }

  public static function login(array $body) {
    $email = $body['email'] ?? null;
    $password = $body['password'] ?? null;
    if (!$email || !$password) {
      http_response_code(400);
      return ['error' => 'email y password son requeridos'];
    }
    $pdo = Database::conn();
    $stmt = $pdo->prepare('SELECT id, password FROM users WHERE email=?');
    $stmt->execute([$email]);
    $user = $stmt->fetch();
    if (!$user || !password_verify($password, $user['password'])) {
      http_response_code(401);
      return ['error' => 'Credenciales inválidas'];
    }
    $token = JWT::encode(['sub' => $user['id'], 'email' => $email]);
    return ['token' => $token];
  }
}
