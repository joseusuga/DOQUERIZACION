<?php
namespace App;

class Middleware {
  public static function requireAuth(): array {
    $hdr = $_SERVER['HTTP_AUTHORIZATION'] ?? '';
    if (!str_starts_with($hdr, 'Bearer ')) {
      http_response_code(401);
      echo json_encode(['error' => 'Token no provisto']);
      exit;
    }
    $token = substr($hdr, 7);
    try {
      $payload = JWT::decode($token);
      return $payload;
    } catch (\Throwable $e) {
      http_response_code(401);
      echo json_encode(['error' => 'Token inválido o expirado']);
      exit;
    }
  }
}
